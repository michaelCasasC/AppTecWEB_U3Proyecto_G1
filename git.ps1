$msg = Read-Host "Enter commit message"
git add .
git commit -m "$msg"
git pull origin main
git push origin main
Write-Host "Commit and push completed."
