<?php
require_once __DIR__ . '/../modules/php/constants.inc.php';
require_once __DIR__ . '/../modules/php/objects/BiomesCard.php';
require_once __DIR__ . '/../modules/php/goals.php';

class HorizontalPairsTest {
    use GoalTrait;
}

function checkPairs($name, $rows, $expected) {
    $grid = [];
    foreach ($rows as $row) {
        $grid[] = array_map(fn($animal) => new Biome($animal, FAKE_LAND), $row);
    }
    $actual = (new HorizontalPairsTest())->calculateGoal2HorizontalAnimals($grid);
    if ($actual !== $expected) {
        throw new RuntimeException("$name: expected $expected, got $actual");
    }
    echo "$name: SUCCESS\n";
}

checkPairs('Screenshot', [
    [0, 0, ANIMAL_PINGUIN, ANIMAL_OTTER, ANIMAL_OTTER, ANIMAL_OTTER],
    [0, 0, ANIMAL_GIRAFFE, ANIMAL_LION, ANIMAL_LION, ANIMAL_GORILLA],
    [0, 0, 0, ANIMAL_GORILLA, ANIMAL_BEAR, ANIMAL_BEAR],
    [0, 0, ANIMAL_CROCODILE, ANIMAL_GIRAFFE, ANIMAL_GIRAFFE, ANIMAL_GORILLA],
    [0, 0, ANIMAL_LION, ANIMAL_FLAMINGO, 0, 0],
    [0, 0, 0, 0, 0, 0],
], 9);
checkPairs('Pairs at both edges and in the middle', [[2, 2, 3, 3, 7, 7]], 9);
checkPairs('Triple at right edge', [[0, 0, 0, 7, 7, 7]], 0);
checkPairs('Triple at left edge', [[7, 7, 7, 0, 0, 0]], 0);
checkPairs('Triple in the middle', [[0, 7, 7, 7, 0, 0]], 0);
checkPairs('Four at right edge', [[0, 0, 7, 7, 7, 7]], 0);
checkPairs('Six identical animals', [[7, 7, 7, 7, 7, 7]], 0);
checkPairs('Separated pairs', [[7, 7, 0, 7, 7, 0]], 6);
checkPairs('Vertical pair', [[7, 0], [7, 0]], 0);
checkPairs('Empty', [[0, 0, 0, 0, 0, 0]], 0);
