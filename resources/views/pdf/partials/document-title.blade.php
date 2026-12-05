@use('App\Modules\ReportCards\Support\PdfDocumentTitle')
<title>{{ PdfDocumentTitle::resolve($documentType, $packets ?? null, $classroom ?? null, $school ?? null, $period ?? null) }}</title>
