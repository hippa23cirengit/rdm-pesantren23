param(
    [switch]$ResetMainDb,
    [switch]$Yes,
    [switch]$Fast,
    [switch]$Santai,
    [switch]$Headless,
    [int]$Slow = 260,
    [int]$Port = 8015
)

$argsList = @('scripts/e2e/run-full-e2e.mjs', "--port=$Port", "--slow=$Slow")
if ($ResetMainDb) { $argsList += '--reset-main-db' }
if ($Yes) { $argsList += '--yes' }
if ($Fast) { $argsList += '--fast' }
if ($Santai) { $argsList += '--santai' }
if ($Headless) { $argsList += '--headless' }

& node @argsList
exit $LASTEXITCODE
