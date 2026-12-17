$ErrorActionPreference = 'Stop'
$project = $PSScriptRoot

$requiredPaths = @(
    'artisan',
    'package.json',
    '.env',
    'vendor/autoload.php',
    'node_modules'
)

foreach ($relativePath in $requiredPaths) {
    if (-not (Test-Path (Join-Path $project $relativePath))) {
        throw "Required path '$relativePath' is missing from '$project'."
    }
}

foreach ($executable in @('php', 'npm')) {
    if (-not (Get-Command $executable -ErrorAction SilentlyContinue)) {
        throw "'$executable' was not found in PATH. Install it or add it to PATH, then rerun this script."
    }
}

$envValues = @{}
foreach ($line in Get-Content -LiteralPath (Join-Path $project '.env')) {
    $trimmed = $line.Trim()
    if ($trimmed -eq '' -or $trimmed.StartsWith('#')) {
        continue
    }

    $parts = $trimmed -split '=', 2
    if ($parts.Count -eq 2) {
        $envValues[$parts[0].Trim()] = $parts[1].Trim().Trim('"').Trim("'")
    }
}

$reverbPort = 8081
foreach ($key in @('REVERB_SERVER_PORT', 'REVERB_PORT')) {
    if ($envValues.ContainsKey($key) -and ($envValues[$key] -match '^\d+$')) {
        $reverbPort = [int] $envValues[$key]
        break
    }
}

$portsToCheck = @(
    @{ Name = 'Laravel'; Port = 8000 },
    @{ Name = 'Reverb'; Port = $reverbPort },
    @{ Name = 'Vite'; Port = 5173 }
)

foreach ($entry in $portsToCheck) {
    $listener = Get-NetTCPConnection -LocalPort $entry.Port -State Listen -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($listener) {
        throw "$($entry.Name) port $($entry.Port) is already in use by PID $($listener.OwningProcess). Stop the existing process before running start-dev.ps1."
    }
}

Push-Location -LiteralPath $project
try {
    & php artisan queue:restart | Out-Null
} finally {
    Pop-Location
}

$services = @(
    @{ Name = 'Laravel'; Command = 'php artisan serve' },
    @{ Name = 'Reverb'; Command = 'php artisan reverb:start' },
    @{ Name = 'Import queue'; Command = 'php artisan queue:work --queue=imports,broadcasts' },
    @{ Name = 'Vite'; Command = 'npm run dev' }
)

$escapedProject = $project.Replace("'", "''")

foreach ($service in $services) {
    $escapedTitle = "$($service.Name) - belajar_app".Replace("'", "''")
    $escapedName = $service.Name.Replace("'", "''")
    $childScript = @"
`$Host.UI.RawUI.WindowTitle = '$escapedTitle'
Set-Location -LiteralPath '$escapedProject'
Write-Host 'Starting $escapedName...' -ForegroundColor Cyan
$($service.Command)
if (`$LASTEXITCODE -ne 0) {
    Write-Host '$escapedName stopped with exit code ' -NoNewline -ForegroundColor Red
    Write-Host `$LASTEXITCODE -ForegroundColor Red
} else {
    Write-Host '$escapedName stopped.' -ForegroundColor Yellow
}
Read-Host 'Press Enter to close this window'
"@
    $encodedCommand = [Convert]::ToBase64String([Text.Encoding]::Unicode.GetBytes($childScript))

    Start-Process -FilePath 'powershell.exe' -WorkingDirectory $project -ArgumentList @(
        '-NoExit',
        '-ExecutionPolicy', 'Bypass',
        '-EncodedCommand', $encodedCommand
    )
}
