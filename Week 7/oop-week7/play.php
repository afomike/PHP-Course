<?php

declare(strict_types=1);

use App\Exceptions\TaskNotFoundException;
use App\Iterators\TaskCollection;
use App\Models\TaskItem;

require __DIR__ . '/vendor/autoload.php';

$deadline = new DateTimeImmutable(
    '2026-11-22 20:00:00',
    new DateTimeZone('Africa/Lagos')
);
$nextWeek = $deadline->modify('+7 days');

echo 'Original deadline: ' . $deadline->format('Y-m-d H:i') . PHP_EOL;
echo 'Next-week deadline: ' . $nextWeek->format('Y-m-d H:i') . PHP_EOL;

$original = new TaskItem(10, 'Prepare lesson notes', $deadline);
$duplicate = clone $original;

echo 'Clone ID: ' . ($duplicate->id ?? 'null') . PHP_EOL;
echo 'Dates are separate: ' . ($original->dueDate !== $duplicate->dueDate ? 'yes' : 'no') . PHP_EOL;

$payload = serialize($original);
$restored = unserialize($payload);
echo 'Restored title: ' . $restored->title . PHP_EOL;

try {
    throw TaskNotFoundException::forId(42);
} catch (TaskNotFoundException $exception) {
    echo 'Caught: ' . $exception->getMessage() . PHP_EOL;
} finally {
    echo 'Exception cleanup complete.' . PHP_EOL;
}

$tasks = new TaskCollection(['Study cloning', 'Build task routes']);
$tasks->add('Practice sessions');

foreach ($tasks as $task) {
    echo '- ' . $task . PHP_EOL;
}
