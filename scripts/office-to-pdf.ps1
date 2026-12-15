param(
    [Parameter(Mandatory = $true)][string]$Source,
    [Parameter(Mandatory = $true)][string]$Target
)

$ErrorActionPreference = 'Stop'

$ext = [System.IO.Path]::GetExtension($Source).ToLowerInvariant()
$targetDir = [System.IO.Path]::GetDirectoryName($Target)

if (-not (Test-Path -LiteralPath $targetDir)) {
    New-Item -ItemType Directory -Force -Path $targetDir | Out-Null
}

if (Test-Path -LiteralPath $Target) {
    Remove-Item -LiteralPath $Target -Force
}

$app = $null

try {
    switch ($ext) {
        { $_ -in '.doc', '.docx', '.rtf' } {
            $app = New-Object -ComObject Word.Application
            $app.Visible = $false
            $app.DisplayAlerts = 0
            $doc = $app.Documents.Open($Source, $false, $true)
            $doc.ExportAsFixedFormat($Target, 17)
            $doc.Close($false)
            $doc = $null
        }
        { $_ -in '.xls', '.xlsx', '.csv' } {
            $app = New-Object -ComObject Excel.Application
            $app.Visible = $false
            $app.DisplayAlerts = $false
            $book = $app.Workbooks.Open($Source, 0, $true)
            $book.ExportAsFixedFormat(0, $Target)
            $book.Close($false)
            $book = $null
        }
        { $_ -in '.ppt', '.pptx' } {
            $app = New-Object -ComObject PowerPoint.Application
            $presentation = $app.Presentations.Open($Source, $true, $false, $false)
            $presentation.SaveAs($Target, 32)
            $presentation.Close()
            $presentation = $null
        }
        default {
            throw "Unsupported file type: $ext"
        }
    }
}
catch {
    Write-Error $_.Exception.Message
    if ($app) {
        try { $app.Quit() } catch {}
    }
    exit 1
}

if ($app) {
    try { $app.Quit() } catch {}
}

if ((Test-Path -LiteralPath $Target) -and ((Get-Item -LiteralPath $Target).Length -gt 0)) {
    exit 0
}

exit 1
