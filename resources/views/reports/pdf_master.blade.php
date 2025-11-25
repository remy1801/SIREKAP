<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">

    <style>
        @page {
            margin: 30px 40px;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.25;
        }

        .page-break {
            page-break-after: always;
        }
    </style>

</head>

<body>

    {{-- ===================== --}}
    {{-- 1. UNDANGAN RAPAT    --}}
    {{-- ===================== --}}
    @include('reports.sections.undangan')
    <div class="page-break"></div>

    {{-- ===================== --}}
    {{-- 2. REKAP ABSENSI     --}}
    {{-- ===================== --}}
    @include('reports.sections.absensi')
    <div class="page-break"></div>

    {{-- ===================== --}}
    {{-- 3. NOTULENSI         --}}
    {{-- ===================== --}}
    @include('reports.sections.notulensi')
    <div class="page-break"></div>

    {{-- ===================== --}}
    {{-- 4. DOKUMENTASI        --}}
    {{-- ===================== --}}
    @include('reports.sections.dokumentasi')

</body>
</html>
