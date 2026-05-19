Write-Host "==> A construir e arrancar os containers..." -ForegroundColor Cyan
docker compose up -d --build

Write-Host "==> A aguardar o MySQL ficar pronto (15s)..." -ForegroundColor Cyan
Start-Sleep -Seconds 15

Write-Host "==> A correr migrations..." -ForegroundColor Cyan
docker compose exec app php artisan migrate --force

Write-Host "==> A correr seeders..." -ForegroundColor Cyan
docker compose exec app php artisan db:seed --force

Write-Host "==> A gerar app key..." -ForegroundColor Cyan
docker compose exec app php artisan key:generate --force

Write-Host "==> A limpar cache..." -ForegroundColor Cyan
docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear

Write-Host ""
Write-Host "Ambiente pronto!" -ForegroundColor Green
Write-Host "App: http://localhost:8000" -ForegroundColor White
Write-Host "Login: admin@autopel.com" -ForegroundColor White
Write-Host "Password: password" -ForegroundColor White
