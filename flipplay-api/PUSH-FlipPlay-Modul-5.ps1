# Push FlipPlay Modul 5 into branch modul-5-demo.
$ErrorActionPreference = 'Stop'
$repoUrl = 'https://github.com/Iyaka128/FlipPlay-Modul-4.git'
$branch = 'modul-5-demo'
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$clonePath = Join-Path $env:TEMP 'FlipPlay-Modul-5-Git-Publish'
$destination = Join-Path $clonePath 'flipplay-api'

if (-not (Get-Command git -ErrorAction SilentlyContinue)) { throw 'Git belum terpasang.' }
if (Test-Path $clonePath) { Remove-Item $clonePath -Recurse -Force }

git clone --branch $branch $repoUrl $clonePath
if ($LASTEXITCODE -ne 0) { throw 'Gagal clone branch modul-5-demo.' }

# Hanya mengganti folder Laravel dalam clone sementara, tidak menyentuh branch main.
if (Test-Path $destination) { Remove-Item $destination -Recurse -Force }
New-Item -ItemType Directory -Path $destination | Out-Null
robocopy $projectRoot $destination /E /XD vendor node_modules .git /XF .env /R:2 /W:1
if ($LASTEXITCODE -ge 8) { throw "Robocopy gagal dengan kode $LASTEXITCODE." }

if (Test-Path (Join-Path $destination '.env')) { Remove-Item (Join-Path $destination '.env') -Force }
git -C $clonePath add -A
git -C $clonePath commit -m 'Add FlipPlay Module 5 demo: JWT, roles, Creator Studio and storage'
if ($LASTEXITCODE -ne 0) { throw 'Commit gagal. Periksa konfigurasi Git.' }
git -C $clonePath push origin $branch
if ($LASTEXITCODE -ne 0) { throw 'Push gagal. Periksa autentikasi dan izin GitHub.' }
Write-Host 'Berhasil push ke https://github.com/Iyaka128/FlipPlay-Modul-4/tree/modul-5-demo' -ForegroundColor Green
Write-Host "Folder clone lokal: $clonePath"
