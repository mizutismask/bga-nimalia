<?php
require_once __DIR__ . '/../modules/php/constants.inc.php';
require_once __DIR__ . '/../modules/php/objects/BiomesCard.php';
require_once __DIR__ . '/../modules/php/goals.php';

class LongestRiverTest {
    use GoalTrait;
}
$game = new LongestRiverTest();
function checkRiver($name, $segments, $length, $score) {
    global $game;
    $grid = array_fill(0, 6, array_fill(0, 6, new Biome(0, -1)));
    foreach ($segments as [$row, $col, $direction]) {
        $grid[$row][$col] = new Biome(ANIMAL_OTTER, LAND_SNOW, $direction);
    }
    $actualLength = $game->calculateLongestContinuousRiver($grid);
    $actualScore = $game->calculateGoalMyLongestRiver($grid);
    if ($actualLength !== $length || $actualScore !== $score) {
        throw new RuntimeException("$name: expected $length/$score, got $actualLength/$actualScore");
    }
    echo "$name: SUCCESS\n";
}
checkRiver('Empty', [], 0, 0);
checkRiver('Single', [[0, 0, RIVER_UP]], 1, 0);
checkRiver('Screenshot', [
    [1, 1, RIVER_UP], [2, 1, RIVER_DOWN], [3, 2, RIVER_DOWN],
    [3, 3, RIVER_UP], [3, 4, RIVER_DOWN], [4, 5, RIVER_DOWN],
], 6, 15);
checkRiver('Up diagonal', [[1, 0, RIVER_UP], [0, 1, RIVER_UP]], 2, 1);
checkRiver('Second screenshot: spaces 21, 27, 33', [
    [3, 2, RIVER_UP], [4, 2, RIVER_DOWN], [5, 2, RIVER_UP],
], 3, 3);
checkRiver('Third screenshot: spaces 16, 23, 30', [
    [2, 3, RIVER_UP], [3, 4, RIVER_DOWN], [4, 5, RIVER_DOWN],
], 2, 1);
checkRiver('Fourth screenshot: spaces 9, 3, 4, 11', [
    [0, 2, RIVER_UP], [0, 3, RIVER_DOWN],
    [1, 2, RIVER_DOWN], [1, 4, RIVER_DOWN],
], 4, 6);
checkRiver('Junction screenshot: spaces 16, 17, 21, 22, 23, 29', [
    [2, 3, RIVER_DOWN], [2, 4, RIVER_UP],
    [3, 2, RIVER_DOWN], [3, 3, RIVER_UP], [3, 4, RIVER_DOWN],
    [4, 4, RIVER_DOWN],
], 3, 3);
checkRiver('Down diagonal', [[0, 0, RIVER_DOWN], [1, 1, RIVER_DOWN]], 2, 1);
checkRiver('Parallel neighbors', [[0, 0, RIVER_UP], [0, 1, RIVER_UP]], 1, 0);
checkRiver('Wrong diagonal', [[0, 0, RIVER_UP], [1, 1, RIVER_DOWN]], 1, 0);
checkRiver('Four branches at one corner', [
    [0, 0, RIVER_DOWN], [0, 1, RIVER_UP],
    [1, 0, RIVER_UP], [1, 1, RIVER_DOWN],
], 2, 1);
checkRiver('Loop', [
    [0, 1, RIVER_UP], [0, 2, RIVER_DOWN],
    [1, 1, RIVER_DOWN], [1, 2, RIVER_UP],
], 4, 6);
checkRiver('Score cap', [
    [0, 4, RIVER_UP], [1, 3, RIVER_UP], [2, 2, RIVER_UP],
    [3, 2, RIVER_DOWN], [4, 3, RIVER_DOWN],
    [4, 4, RIVER_UP], [3, 4, RIVER_DOWN],
], 7, 15);

