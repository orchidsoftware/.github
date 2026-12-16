<?php

$minimum = filter_var($argv[1], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 100],
]);

if ($minimum === false) {
    throw new InvalidArgumentException('Minimum coverage must be an integer from 0 to 100.');
}

$metrics = simplexml_load_file('coverage.xml')->project->metrics;
$statements = (int) $metrics['statements'];
$covered = (int) $metrics['coveredstatements'];

if ($statements === 0 || !isset($metrics['coveredstatements'])) {
    throw new RuntimeException('Missing statement data in the Clover report.');
}

$coverage = intdiv($covered * 100, $statements);
$status = $coverage >= $minimum ? 'Pass' : 'Fail';

$summary = json_encode([
    'coverage' => $coverage,
    'statements' => $statements,
    'covered' => $covered,
    'timestamp' => time(),
], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);

if (file_put_contents('coverage-summary.json', $summary) === false) {
    throw new RuntimeException('Unable to write the coverage summary.');
}

echo "## Code Coverage\n\n**$coverage%** · Minimum $minimum% · $status\n";

if ($coverage < $minimum) {
    exit(1);
}

if ($argv[2] === 'true') {
    if (!is_dir('.github/badges')) {
        mkdir('.github/badges', 0755, true);
    }

    $template = file_get_contents(__DIR__.'/badge.svg');
    $badge = str_replace('{{coverage}}', $coverage, $template);

    if (file_put_contents('.github/badges/coverage.svg', $badge) === false) {
        throw new RuntimeException('Unable to write the coverage badge.');
    }
}
