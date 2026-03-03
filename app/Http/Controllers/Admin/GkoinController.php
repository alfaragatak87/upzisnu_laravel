<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GkoinDusun;
use App\Models\GkoinPublicSetting;
use App\Models\GkoinSetoran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GkoinController extends Controller
{
    public function publicIndex(): View
    {
        $defaults = GkoinPublicSetting::defaultData();
        $setting = GkoinPublicSetting::query()->first();
        $canEdit = auth()->user()?->isMainAdmin() ?? false;

        if (! $setting) {
            $setting = new GkoinPublicSetting($defaults);
        } else {
            foreach ($defaults as $key => $value) {
                $currentValue = $setting->{$key};
                if (is_array($value)) {
                    if (! is_array($currentValue) || empty($currentValue)) {
                        $setting->{$key} = $value;
                    }
                    continue;
                }

                if ($currentValue === null || $currentValue === '') {
                    $setting->{$key} = $value;
                }
            }
        }

        return view('admin.gkoin.publik', [
            'setting' => $setting,
            'canEdit' => $canEdit,
        ]);
    }

    public function publicUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name_display' => ['required', 'string', 'max:150'],
            'site_tagline' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:40'],

            'home_badge' => ['required', 'string', 'max:120'],
            'home_title' => ['required', 'string', 'max:190'],
            'home_description' => ['required', 'string', 'max:2000'],
            'home_focus' => ['required', 'string', 'max:190'],
            'home_social_title' => ['required', 'string', 'max:190'],
            'home_social_description' => ['required', 'string', 'max:2000'],

            'program_page_badge' => ['required', 'string', 'max:120'],
            'program_page_title' => ['required', 'string', 'max:190'],
            'program_page_description' => ['required', 'string', 'max:2000'],

            'berita_page_badge' => ['required', 'string', 'max:120'],
            'berita_page_title' => ['required', 'string', 'max:190'],
            'berita_page_description' => ['required', 'string', 'max:2000'],

            'galeri_page_badge' => ['required', 'string', 'max:120'],
            'galeri_page_title' => ['required', 'string', 'max:190'],
            'galeri_page_description' => ['required', 'string', 'max:2000'],

            'tentang_page_badge' => ['required', 'string', 'max:120'],
            'tentang_page_title' => ['required', 'string', 'max:190'],
            'tentang_page_description' => ['required', 'string', 'max:2000'],

            'donasi_page_badge' => ['required', 'string', 'max:120'],
            'donasi_page_title' => ['required', 'string', 'max:190'],
            'donasi_page_description' => ['required', 'string', 'max:2000'],

            'kontak_page_badge' => ['required', 'string', 'max:120'],
            'kontak_page_title' => ['required', 'string', 'max:190'],
            'kontak_page_description' => ['required', 'string', 'max:2000'],

            'donation_bank_name' => ['required', 'string', 'max:100'],
            'donation_account_number' => ['required', 'string', 'max:100'],
            'donation_account_holder' => ['required', 'string', 'max:150'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_address' => ['required', 'string', 'max:2000'],
            'social_tiktok_url' => ['nullable', 'url', 'max:255'],
            'social_facebook_url' => ['nullable', 'url', 'max:255'],
            'social_instagram_url' => ['nullable', 'url', 'max:255'],

            'badge_text' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_description' => ['required', 'string', 'max:2000'],
            'info_title' => ['required', 'string', 'max:150'],
            'info_description' => ['required', 'string', 'max:2000'],

            'about_mission_lines' => ['required', 'string', 'max:4000'],
            'about_values_lines' => ['required', 'string', 'max:4000'],
        ]);

        $defaults = GkoinPublicSetting::defaultData();
        $programCards = $this->cleanProgramCards($request->input('program_cards', []));
        $newsCards = $this->cleanNewsCards($request->input('news_cards', []));
        $galleryItems = $this->cleanGalleryItems($request->input('gallery_items', []));
        $managementItems = $this->cleanManagementItems($request->input('management_items', []));
        $missionItems = $this->cleanLineList((string) $validated['about_mission_lines']);
        $aboutValues = $this->cleanLineList((string) $validated['about_values_lines']);

        $payload = array_merge($validated, [
            'program_cards' => ! empty($programCards) ? $programCards : $defaults['program_cards'],
            'news_cards' => ! empty($newsCards) ? $newsCards : $defaults['news_cards'],
            'gallery_items' => ! empty($galleryItems) ? $galleryItems : $defaults['gallery_items'],
            'management_items' => ! empty($managementItems) ? $managementItems : $defaults['management_items'],
            'about_mission_items' => ! empty($missionItems) ? $missionItems : $defaults['about_mission_items'],
            'about_values' => ! empty($aboutValues) ? $aboutValues : $defaults['about_values'],
        ]);

        unset($payload['about_mission_lines'], $payload['about_values_lines']);

        GkoinPublicSetting::query()->updateOrCreate(
            ['id' => 1],
            $payload
        );

        return redirect()
            ->route('admin.gkoin.public.index')
            ->with('status', 'Semua pengaturan halaman publik berhasil diperbarui.');
    }

    public function dusunIndex(): View
    {
        $dusuns = GkoinDusun::orderBy('nama')->get();
        $petugasMap = User::where('is_admin', false)
            ->whereNotNull('gkoin_dusun_id')
            ->orderBy('name')
            ->get()
            ->keyBy('gkoin_dusun_id');

        return view('admin.gkoin.dusun', [
            'dusuns' => $dusuns,
            'petugasMap' => $petugasMap,
            'maxDusun' => 6,
        ]);
    }

    public function dusunStore(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:gkoin_dusuns,nama'],
        ]);

        if (GkoinDusun::count() >= 6) {
            return redirect()
                ->route('admin.gkoin.dusun.index')
                ->withErrors(['nama' => 'Maksimal dusun adalah 6.'])
                ->withInput();
        }

        GkoinDusun::create([
            'nama' => trim((string) $request->input('nama')),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.gkoin.dusun.index')
            ->with('status', 'Dusun berhasil ditambahkan.');
    }

    public function petugasUpsert(Request $request, GkoinDusun $dusun): RedirectResponse
    {
        $petugas = User::where('is_admin', false)
            ->where('gkoin_dusun_id', $dusun->id)
            ->first();

        $defaultPassword = '12345678';

        if (! $petugas) {
            [$username, $email] = $this->generatePetugasIdentity($dusun);

            User::create([
                'name' => 'Petugas '.$dusun->nama,
                'email' => $email,
                'password' => $defaultPassword,
                'is_admin' => false,
                'is_active' => true,
                'must_change_password' => true,
                'gkoin_dusun_id' => $dusun->id,
                'email_verified_at' => now(),
            ]);

            return redirect()
                ->route('admin.gkoin.dusun.index')
                ->with('status', "Akun petugas dusun berhasil dibuat. Username: {$username} | Password default: {$defaultPassword}");
        }

        $petugas->password = $defaultPassword;
        $petugas->is_active = true;
        $petugas->must_change_password = true;
        $petugas->email_verified_at = now();
        $petugas->is_admin = false;
        $petugas->gkoin_dusun_id = $dusun->id;
        $petugas->save();

        $username = $this->usernameFromEmail($petugas->email);

        return redirect()
            ->route('admin.gkoin.dusun.index')
            ->with('status', "Password petugas dusun direset. Username: {$username} | Password default: {$defaultPassword}");
    }

    public function petugasDestroy(GkoinDusun $dusun): RedirectResponse
    {
        $petugas = User::where('is_admin', false)
            ->where('gkoin_dusun_id', $dusun->id)
            ->first();

        if (! $petugas) {
            return redirect()
                ->route('admin.gkoin.dusun.index')
                ->withErrors(['nama' => 'Akun petugas tidak ditemukan.']);
        }

        $petugas->delete();

        return redirect()
            ->route('admin.gkoin.dusun.index')
            ->with('status', 'Akun petugas dusun berhasil dihapus.');
    }

    public function dusunDestroy(GkoinDusun $dusun): RedirectResponse
    {
        User::where('is_admin', false)
            ->where('gkoin_dusun_id', $dusun->id)
            ->delete();
        $dusun->delete();

        return redirect()
            ->route('admin.gkoin.dusun.index')
            ->with('status', 'Dusun berhasil dihapus.');
    }

    public function setoranIndex(Request $request): View
    {
        [$month, $year] = $this->resolvePeriod($request);

        $dusuns = GkoinDusun::where('is_active', true)->orderBy('nama')->get();
        $setorans = GkoinSetoran::where('bulan', $month)
            ->where('tahun', $year)
            ->with('dusun')
            ->get();

        return view('admin.gkoin.setoran', [
            'month' => $month,
            'year' => $year,
            'dusuns' => $dusuns,
            'setoranMap' => $setorans->keyBy('dusun_id'),
            'totalNominal' => $setorans->sum('nominal'),
        ]);
    }

    public function setoranStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dusun_id' => ['required', 'exists:gkoin_dusuns,id'],
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2100'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'penyetor' => ['nullable', 'string', 'max:120'],
            'tanggal_setor' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
        ]);

        GkoinSetoran::updateOrCreate(
            [
                'dusun_id' => (int) $validated['dusun_id'],
                'bulan' => (int) $validated['bulan'],
                'tahun' => (int) $validated['tahun'],
            ],
            [
                'nominal' => (int) $validated['nominal'],
                'penyetor' => $validated['penyetor'] ?: null,
                'tanggal_setor' => $validated['tanggal_setor'] ?: null,
                'catatan' => $validated['catatan'] ?: null,
            ]
        );

        return redirect()
            ->route('admin.gkoin.setoran.index', [
                'month' => (int) $validated['bulan'],
                'year' => (int) $validated['tahun'],
            ])
            ->with('status', 'Setoran berhasil disimpan.');
    }

    public function setoranDestroy(Request $request, GkoinSetoran $setoran): RedirectResponse
    {
        $month = (int) ($request->query('month') ?? $request->input('month') ?? $setoran->bulan);
        $year = (int) ($request->query('year') ?? $request->input('year') ?? $setoran->tahun);

        $setoran->delete();

        return redirect()
            ->route('admin.gkoin.setoran.index', [
                'month' => $month,
                'year' => $year,
            ])
            ->with('status', 'Data setoran berhasil dihapus.');
    }

    public function rekapIndex(Request $request): View
    {
        [$month, $year] = $this->resolvePeriod($request);

        $dusuns = GkoinDusun::where('is_active', true)->orderBy('nama')->get();
        $setoranMap = GkoinSetoran::where('bulan', $month)
            ->where('tahun', $year)
            ->get()
            ->keyBy('dusun_id');

        $totalDusun = $dusuns->count();
        $sudahSetor = $setoranMap->filter(fn (GkoinSetoran $item) => $item->nominal > 0)->count();
        $belumSetor = max(0, $totalDusun - $sudahSetor);
        $capaian = $totalDusun > 0 ? round(($sudahSetor / $totalDusun) * 100, 2) : 0;
        $totalNominal = $setoranMap->sum('nominal');

        $yearlyTotals = GkoinSetoran::selectRaw('bulan, SUM(nominal) as total')
            ->where('tahun', $year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        return view('admin.gkoin.rekap', [
            'month' => $month,
            'year' => $year,
            'dusuns' => $dusuns,
            'setoranMap' => $setoranMap,
            'totalDusun' => $totalDusun,
            'sudahSetor' => $sudahSetor,
            'belumSetor' => $belumSetor,
            'capaian' => $capaian,
            'totalNominal' => $totalNominal,
            'yearlyTotals' => $yearlyTotals,
        ]);
    }

    public function rekapExportMonthly(Request $request): StreamedResponse
    {
        [$month, $year] = $this->resolvePeriod($request);

        $dusuns = GkoinDusun::where('is_active', true)->orderBy('nama')->get();
        $setoranMap = GkoinSetoran::where('bulan', $month)
            ->where('tahun', $year)
            ->get()
            ->keyBy('dusun_id');

        $totalDusun = $dusuns->count();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Bulanan');
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_PORTRAIT);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageMargins()->setTop(0.4);
        $sheet->getPageMargins()->setBottom(0.4);
        $sheet->getPageMargins()->setLeft(0.3);
        $sheet->getPageMargins()->setRight(0.3);
        $sheet->setShowGridlines(false);

        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');
        $sheet->mergeCells('A4:G4');
        $sheet->setCellValue('A1', 'UPZISNU Pandanwangi 01');
        $sheet->setCellValue('A2', 'REKAP SETORAN G-KOIN BULANAN');
        $sheet->setCellValue('A3', sprintf('Periode: %02d/%04d', $month, $year));
        $sheet->setCellValue('A4', 'Dokumen Internal');

        $sheet->mergeCells('A6:B6');
        $sheet->setCellValue('A6', 'Ringkasan');
        $sheet->setCellValue('A7', 'Total Dusun');
        $sheet->setCellValue('B7', $totalDusun);
        $sheet->setCellValue('A8', 'Sudah Setor');
        $sheet->setCellValue('B8', 0);
        $sheet->setCellValue('A9', 'Belum Setor');
        $sheet->setCellValue('B9', 0);
        $sheet->setCellValue('A10', 'Capaian (%)');
        $sheet->setCellValue('B10', 0);
        $sheet->setCellValue('A11', 'Total Nominal');
        $sheet->setCellValue('B11', 0);

        $startRow = 13;
        $headers = ['No', 'Dusun', 'Nominal', 'Penyetor', 'Tanggal Setor', 'Status', 'Catatan'];
        foreach ($headers as $idx => $header) {
            $sheet->setCellValueByColumnAndRow($idx + 1, $startRow, $header);
        }

        $rowNum = $startRow + 1;
        foreach ($dusuns as $index => $dusun) {
            $row = $setoranMap->get($dusun->id);
            $sheet->setCellValue("A{$rowNum}", $index + 1);
            $sheet->setCellValue("B{$rowNum}", $dusun->nama);
            $sheet->setCellValue("C{$rowNum}", (int) ($row->nominal ?? 0));
            $sheet->setCellValue("D{$rowNum}", $row->penyetor ?? '-');
            $sheet->setCellValue("E{$rowNum}", $row?->tanggal_setor?->format('Y-m-d') ?? '-');
            $sheet->setCellValue("F{$rowNum}", ($row && ((int) $row->nominal > 0)) ? 'Sudah' : 'Belum');
            $sheet->setCellValue("G{$rowNum}", $row->catatan ?? '');
            $rowNum++;
        }

        $lastDataRow = max($startRow + 1, $rowNum - 1);
        $actualDataEndRow = $rowNum - 1;

        $formulaStart = $startRow + 1;
        $formulaEnd = $lastDataRow;
        $sheet->setCellValue('B8', "=COUNTIF(F{$formulaStart}:F{$formulaEnd},\"Sudah\")");
        $sheet->setCellValue('B9', "=COUNTIF(F{$formulaStart}:F{$formulaEnd},\"Belum\")");
        $sheet->setCellValue('B10', '=IF(B7=0,0,B8/B7)');
        $sheet->setCellValue('B11', "=SUM(C{$formulaStart}:C{$formulaEnd})");

        $sheet->getStyle('A1:G3')->applyFromArray($this->titleStyle());
        $sheet->getStyle('A4:G4')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle('A6:B6')->applyFromArray($this->sectionTitleStyle());
        $sheet->getStyle('A7:B11')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A7:A11')->applyFromArray($this->summaryLabelStyle());
        $sheet->getStyle('B7:B11')->applyFromArray($this->summaryValueStyle());
        $sheet->getStyle("A{$startRow}:G{$startRow}")->applyFromArray($this->headerStyle());
        $sheet->getStyle("A{$startRow}:G{$lastDataRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('C'.($startRow + 1).":C{$lastDataRow}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('B10')->getNumberFormat()->setFormatCode('0.00%');
        $sheet->getStyle('B11')->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A'.($startRow + 1).":A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E'.($startRow + 1).":E{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F'.($startRow + 1).":F{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G'.($startRow + 1).":G{$lastDataRow}")->getAlignment()->setWrapText(true);

        for ($r = $startRow + 1; $r <= $actualDataEndRow; $r++) {
            $status = (string) $sheet->getCell("F{$r}")->getValue();
            $sheet->getStyle("F{$r}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $status === 'Sudah' ? 'DCFCE7' : 'FEF9C3'],
                ],
            ]);
        }

        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(14);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(14);
        $sheet->getColumnDimension('F')->setWidth(12);
        $sheet->getColumnDimension('G')->setWidth(28);
        $sheet->freezePane('A14');
        $sheet->setAutoFilter("A{$startRow}:G{$lastDataRow}");

        $metaRow = $lastDataRow + 2;
        $sheet->mergeCells("A{$metaRow}:G{$metaRow}");
        $sheet->setCellValue("A{$metaRow}", 'Dicetak: '.now()->format('d-m-Y H:i'));
        $sheet->getStyle("A{$metaRow}:G{$metaRow}")->applyFromArray([
            'font' => ['size' => 9, 'italic' => true, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);

        return $this->downloadSpreadsheet(
            $spreadsheet,
            sprintf('rekap-gkoin-bulanan-%04d-%02d.xlsx', $year, $month)
        );
    }

    public function rekapExportYearly(Request $request): StreamedResponse
    {
        $year = (int) $request->query('year', now()->year);
        $year = max(2020, min(2100, $year));

        $dusuns = GkoinDusun::where('is_active', true)->orderBy('nama')->get();
        $setoranMap = GkoinSetoran::where('tahun', $year)
            ->get()
            ->keyBy(fn (GkoinSetoran $item) => $item->dusun_id.'-'.$item->bulan);

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tahunan');
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageMargins()->setTop(0.4);
        $sheet->getPageMargins()->setBottom(0.4);
        $sheet->getPageMargins()->setLeft(0.3);
        $sheet->getPageMargins()->setRight(0.3);
        $sheet->setShowGridlines(false);

        $sheet->mergeCells('A1:O1');
        $sheet->mergeCells('A2:O2');
        $sheet->mergeCells('A3:O3');
        $sheet->mergeCells('A4:O4');
        $sheet->setCellValue('A1', 'UPZISNU Pandanwangi 01');
        $sheet->setCellValue('A2', 'REKAP SETORAN G-KOIN TAHUNAN');
        $sheet->setCellValue('A3', sprintf('Tahun: %04d', $year));
        $sheet->setCellValue('A4', 'Format Lanskap A4 - Ringkasan 12 Bulan');

        $headerRow = 6;
        $headers = ['No', 'Dusun'];
        for ($month = 1; $month <= 12; $month++) {
            $headers[] = sprintf('Bln %02d', $month);
        }
        $headers[] = 'Total';
        foreach ($headers as $idx => $header) {
            $sheet->setCellValueByColumnAndRow($idx + 1, $headerRow, $header);
        }

        $rowNum = $headerRow + 1;
        foreach ($dusuns as $index => $dusun) {
            $sheet->setCellValue("A{$rowNum}", $index + 1);
            $sheet->setCellValue("B{$rowNum}", $dusun->nama);

            for ($month = 1; $month <= 12; $month++) {
                $col = $month + 2;
                $nominal = (int) ($setoranMap->get($dusun->id.'-'.$month)->nominal ?? 0);
                $sheet->setCellValueByColumnAndRow($col, $rowNum, $nominal);
            }
            $sheet->setCellValue("O{$rowNum}", "=SUM(C{$rowNum}:N{$rowNum})");
            $rowNum++;
        }

        $summaryRow = $rowNum;
        $sheet->setCellValue("A{$summaryRow}", 'TOTAL');
        $sheet->setCellValue("B{$summaryRow}", '');
        $firstDataRow = $headerRow + 1;
        $lastDataRow = $summaryRow - 1;

        if ($lastDataRow >= $firstDataRow) {
            for ($month = 1; $month <= 12; $month++) {
                $col = $month + 2;
                $colLetter = chr(ord('A') + $col - 1);
                $sheet->setCellValueByColumnAndRow($col, $summaryRow, "=SUM({$colLetter}{$firstDataRow}:{$colLetter}{$lastDataRow})");
            }
            $sheet->setCellValue("O{$summaryRow}", "=SUM(O{$firstDataRow}:O{$lastDataRow})");
        } else {
            for ($month = 1; $month <= 12; $month++) {
                $col = $month + 2;
                $sheet->setCellValueByColumnAndRow($col, $summaryRow, 0);
            }
            $sheet->setCellValue("O{$summaryRow}", 0);
        }

        $sheet->getStyle('A1:O3')->applyFromArray($this->titleStyle());
        $sheet->getStyle('A4:O4')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle("A{$headerRow}:O{$headerRow}")->applyFromArray($this->headerStyle());
        $sheet->getStyle("A{$headerRow}:O{$summaryRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('C'.($headerRow + 1).":O{$summaryRow}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A'.($headerRow + 1).":A{$summaryRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("C{$headerRow}:O{$summaryRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("A{$summaryRow}:O{$summaryRow}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F3F4F6'],
            ],
        ]);

        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(22);
        foreach (range('C', 'N') as $col) {
            $sheet->getColumnDimension($col)->setWidth(12);
        }
        $sheet->getColumnDimension('O')->setWidth(14);
        $sheet->freezePane('C7');
        $sheet->setAutoFilter("A{$headerRow}:O{$summaryRow}");

        $metaRow = $summaryRow + 2;
        $sheet->mergeCells("A{$metaRow}:O{$metaRow}");
        $sheet->setCellValue("A{$metaRow}", 'Dicetak: '.now()->format('d-m-Y H:i'));
        $sheet->getStyle("A{$metaRow}:O{$metaRow}")->applyFromArray([
            'font' => ['size' => 9, 'italic' => true, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);

        return $this->downloadSpreadsheet(
            $spreadsheet,
            sprintf('rekap-gkoin-tahunan-%04d.xlsx', $year)
        );
    }

    private function resolvePeriod(Request $request): array
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        $month = max(1, min(12, $month));
        $year = max(2020, min(2100, $year));

        return [$month, $year];
    }

    private function generatePetugasIdentity(GkoinDusun $dusun): array
    {
        $base = 'petugas-'.Str::slug($dusun->nama);
        if ($base === 'petugas-') {
            $base = 'petugas-dusun';
        }

        $username = $base;
        $counter = 1;
        while (User::where('email', $username.'@upzisnu.local')->exists()) {
            $counter++;
            $username = $base.'-'.$counter;
        }

        return [$username, $username.'@upzisnu.local'];
    }

    private function usernameFromEmail(string $email): string
    {
        return Str::before($email, '@');
    }

    /**
     * @param mixed $rows
     * @return array<int, array<string, string>>
     */
    private function cleanProgramCards(mixed $rows): array
    {
        if (! is_array($rows)) {
            return [];
        }

        $cleaned = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $category = trim((string) ($row['category'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));
            $image = $this->normalizePath((string) ($row['image'] ?? ''));

            if ($title === '' || $category === '' || $description === '' || $image === '') {
                continue;
            }

            $cleaned[] = [
                'title' => Str::limit($title, 160, ''),
                'category' => Str::limit($category, 80, ''),
                'description' => Str::limit($description, 500, ''),
                'image' => $image,
            ];
        }

        return array_slice($cleaned, 0, 8);
    }

    /**
     * @param mixed $rows
     * @return array<int, array<string, string>>
     */
    private function cleanNewsCards(mixed $rows): array
    {
        if (! is_array($rows)) {
            return [];
        }

        $cleaned = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $date = trim((string) ($row['date'] ?? ''));
            $excerpt = trim((string) ($row['excerpt'] ?? ''));
            $image = $this->normalizePath((string) ($row['image'] ?? ''));

            if ($title === '' || $date === '' || $excerpt === '' || $image === '') {
                continue;
            }

            $cleaned[] = [
                'title' => Str::limit($title, 180, ''),
                'date' => Str::limit($date, 80, ''),
                'excerpt' => Str::limit($excerpt, 700, ''),
                'image' => $image,
            ];
        }

        return array_slice($cleaned, 0, 8);
    }

    /**
     * @param mixed $rows
     * @return array<int, array<string, string>>
     */
    private function cleanGalleryItems(mixed $rows): array
    {
        if (! is_array($rows)) {
            return [];
        }

        $cleaned = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $src = $this->normalizePath((string) ($row['src'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            $caption = trim((string) ($row['caption'] ?? ''));

            if ($src === '' || $title === '' || $caption === '') {
                continue;
            }

            $cleaned[] = [
                'src' => $src,
                'title' => Str::limit($title, 120, ''),
                'caption' => Str::limit($caption, 500, ''),
            ];
        }

        return array_slice($cleaned, 0, 12);
    }

    /**
     * @param mixed $rows
     * @return array<int, array<string, string>>
     */
    private function cleanManagementItems(mixed $rows): array
    {
        if (! is_array($rows)) {
            return [];
        }

        $cleaned = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $jabatan = trim((string) ($row['jabatan'] ?? ''));
            $nama = trim((string) ($row['nama'] ?? ''));

            if ($jabatan === '' || $nama === '') {
                continue;
            }

            $cleaned[] = [
                'jabatan' => Str::limit($jabatan, 100, ''),
                'nama' => Str::limit($nama, 120, ''),
            ];
        }

        return array_slice($cleaned, 0, 12);
    }

    /**
     * @return array<int, string>
     */
    private function cleanLineList(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $cleaned = [];

        foreach ($lines as $line) {
            $value = trim((string) $line);
            if ($value === '') {
                continue;
            }
            $cleaned[] = Str::limit($value, 160, '');
        }

        return array_slice($cleaned, 0, 16);
    }

    private function normalizePath(string $path): string
    {
        $value = trim($path);
        if ($value === '') {
            return '';
        }

        return str_starts_with($value, '/') ? $value : '/'.$value;
    }

    private function titleStyle(): array
    {
        return [
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ];
    }

    private function sectionTitleStyle(): array
    {
        return [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '166534'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
            ],
        ];
    }

    private function summaryLabelStyle(): array
    {
        return [
            'font' => ['bold' => true, 'color' => ['rgb' => '374151']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F9FAFB'],
            ],
        ];
    }

    private function summaryValueStyle(): array
    {
        return [
            'font' => ['bold' => true, 'color' => ['rgb' => '111827']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'ECFDF5'],
            ],
        ];
    }

    private function headerStyle(): array
    {
        return [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '111827'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ];
    }

    private function downloadSpreadsheet(Spreadsheet $spreadsheet, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
