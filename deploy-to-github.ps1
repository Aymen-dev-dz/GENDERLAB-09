$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot

if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
    Write-Host "Installation de Git via winget..." -ForegroundColor Cyan
    winget install --id Git.Git -e --source winget --accept-package-agreements --accept-source-agreements
    $env:Path = [System.Environment]::GetEnvironmentVariable("Path","Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path","User")
}

git remote set-url origin https://github.com/Aymen-dev-dz/GENDERLAB-09.git
git add .
$status = git status --porcelain
if ($status) {
    git commit -m "GenDer Lab: version finale production prete pour Render"
}
git push -u origin main

Write-Host "`nPush termine sur https://github.com/Aymen-dev-dz/GENDERLAB-09 !" -ForegroundColor Green
Write-Host "Ouvrez Render -> New + -> Blueprint -> selectionnez Aymen-dev-dz/GENDERLAB-09." -ForegroundColor Cyan
