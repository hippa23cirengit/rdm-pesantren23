param(
    [switch]$ResetMainDb,
    [switch]$Yes,
    [switch]$Fast,
    [switch]$Headless,
    [int]$Slow = 110,
    [int]$Port = 8015
)

$argsList = @('scripts/e2e/run-full-e2e.mjs', "--port=$Port", "--slow=$Slow")
if ($ResetMainDb) { $argsList += '--reset-main-db' }
if ($Yes) { $argsList += '--yes' }
if ($Fast) { $argsList += '--fast' }
if ($Headless) { $argsList += '--headless' }

& node @argsList
exit $LASTEXITCODE
