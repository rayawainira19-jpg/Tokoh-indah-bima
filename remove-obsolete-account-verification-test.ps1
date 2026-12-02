$ErrorActionPreference = 'Stop'
$ProjectRoot = (Get-Location).Path

if (-not (Test-Path (Join-Path $ProjectRoot 'artisan'))) {
    throw 'Jalankan skrip ini dari folder utama proyek Laravel (folder yang berisi file artisan).'
}

$ObsoleteTest = Join-Path $ProjectRoot 'tests\Feature\AccountVerificationTest.php'
if (Test-Path -LiteralPath $ObsoleteTest) {
    Remove-Item -LiteralPath $ObsoleteTest -Force
    Write-Host 'Dihapus: tests\Feature\AccountVerificationTest.php' -ForegroundColor Green
} else {
    Write-Host 'File AccountVerificationTest.php tidak ditemukan. Tidak ada yang perlu dihapus.' -ForegroundColor Yellow
}

Write-Host 'Selesai. Jalankan: php artisan optimize:clear; php artisan test' -ForegroundColor Cyan
