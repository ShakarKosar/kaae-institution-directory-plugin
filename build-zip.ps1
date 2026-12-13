# Builds dist\kaae-institution-directory-plugin.zip (the installable plugin).
# The ZIP contains a kaae-institution-directory/ folder, as WordPress expects.
# Sample content, docs and Git files are left out.
# Run: powershell -ExecutionPolicy Bypass -File build-zip.ps1

Add-Type -AssemblyName System.IO.Compression, System.IO.Compression.FileSystem

$source  = $PSScriptRoot
$name    = 'kaae-institution-directory'
$dist    = Join-Path $source 'dist'
$zipPath = Join-Path $dist "$name-plugin.zip"
$exclude = @('.git', 'dist', 'docs', 'sample-content', '.gitignore', '.gitattributes', 'build-zip.ps1')

New-Item -ItemType Directory -Force -Path $dist | Out-Null
if (Test-Path $zipPath) { Remove-Item $zipPath }

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, 'Create')
Get-ChildItem -Path $source -Recurse -File | ForEach-Object {
    $relative = $_.FullName.Substring($source.Length + 1)
    if ($exclude -notcontains ($relative -split '\\')[0]) {
        $entry = "$name/" + ($relative -replace '\\', '/')
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $entry) | Out-Null
    }
}
$zip.Dispose()

Write-Host "Created $zipPath"
