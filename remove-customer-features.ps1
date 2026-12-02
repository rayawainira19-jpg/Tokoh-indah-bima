$ErrorActionPreference = 'Stop'
$ProjectRoot = (Get-Location).Path
if (-not (Test-Path (Join-Path $ProjectRoot 'artisan'))) {
    throw 'Jalankan skrip ini dari folder utama proyek Laravel (folder yang berisi file artisan).'
}

$Paths = @(
    'app/Http/Controllers/CartController.php',
    'app/Http/Controllers/CustomerController.php',
    'app/Http/Controllers/EmailVerificationController.php',
    'app/Http/Controllers/PhoneVerificationController.php',
    'app/Http/Controllers/PublicController.php',
    'app/Http/Controllers/Owner/CustomerController.php',
    'app/Http/Middleware/EnsureAccountVerified.php',
    'app/Http/Requests/CheckoutRequest.php',
    'app/Models/CustomerAddress.php',
    'app/Models/PhoneVerification.php',
    'app/Models/Testimonial.php',
    'app/Services/CartService.php',
    'app/Services/FonnteWhatsApp.php',
    'app/Services/PhoneVerificationService.php',
    'app/Services/MekariQontakWhatsApp.php',
    'app/Support/IndonesianPhoneNumber.php',
    'config/fonnte.php',
    'config/qontak.php',
    'resources/views/auth/register.blade.php',
    'resources/views/auth/verify-account.blade.php',
    'resources/views/auth/verify-phone.blade.php',
    'resources/views/owner/customers.blade.php',
    'tests/Feature/AccountVerificationTest.php',
    'docs/PERBAIKAN-TEST.md',
    'resources/views/customer',
    'resources/views/public',
    'resources/views/layouts/app.blade.php'
)

foreach ($RelativePath in $Paths) {
    $FullPath = Join-Path $ProjectRoot $RelativePath
    if (Test-Path $FullPath) {
        Remove-Item -LiteralPath $FullPath -Recurse -Force
        Write-Host "Dihapus: $RelativePath"
    }
}

Write-Host 'Pembersihan file fitur pelanggan selesai. Jalankan php artisan optimize:clear dan php artisan migrate.' -ForegroundColor Green
