# Builds dist\kaae-institution-directory-plugin.zip (the installable plugin)
# directly from a Git tag, so every file in the ZIP is byte-for-byte the same
# as the tagged source on GitHub. Uncommitted changes are never included.
#
# The ZIP contains a kaae-institution-directory/ folder, as WordPress expects.
# Files marked export-ignore in .gitattributes (docs, sample content, this
# script) are left out.
#
# Run: powershell -ExecutionPolicy Bypass -File build-zip.ps1 -Tag v1.1.1

param(
    [Parameter(Mandatory = $true)]
    [string]$Tag
)

$ErrorActionPreference = 'Stop'

$git = (Get-Command git -ErrorAction SilentlyContinue).Source
if (-not $git) { $git = 'C:\Program Files\Git\cmd\git.exe' }

$source  = $PSScriptRoot
$dist    = Join-Path $source 'dist'
$zipPath = Join-Path $dist 'kaae-institution-directory-plugin.zip'

& $git -C $source rev-parse --verify --quiet "refs/tags/$Tag" | Out-Null
if ($LASTEXITCODE -ne 0) { throw "Tag '$Tag' does not exist. Commit your changes, then: git tag $Tag" }

# The plugin version inside the tagged code must match the tag name (v1.1.1 -> 1.1.1),
# so a tag placed on the wrong commit is caught before anything is built.
$header  = & $git -C $source show "${Tag}:kaae-institution-directory.php"
$version = ([regex]::Match(($header -join "`n"), 'Version:\s*(\S+)')).Groups[1].Value
if ($version -ne ($Tag -replace '^v', '')) {
    throw "Tag $Tag contains plugin version '$version'. Commit the version change before tagging."
}

# The tag must already be on GitHub at the same commit, so the ZIP matches the published source.
$local  = (& $git -C $source rev-parse "$Tag^{commit}").Trim()
$remote = & $git -C $source ls-remote origin "refs/tags/$Tag^{}" "refs/tags/$Tag"
$remoteCommit = ($remote | ForEach-Object { ($_ -split '\s+')[0] }) | Where-Object { $_ -eq $local }
if (-not $remoteCommit) {
    throw "Tag $Tag is not on GitHub at commit $local yet. Push it first: git push origin main $Tag"
}

New-Item -ItemType Directory -Force -Path $dist | Out-Null
if (Test-Path $zipPath) { Remove-Item $zipPath }

& $git -C $source archive --format=zip --prefix=kaae-institution-directory/ --output="$zipPath" $Tag
if ($LASTEXITCODE -ne 0) { throw 'git archive failed' }

Write-Host "Created $zipPath from tag $Tag"
