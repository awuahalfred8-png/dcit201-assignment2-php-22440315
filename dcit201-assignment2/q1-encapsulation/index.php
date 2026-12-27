<?php
// Name: Alfred Kwame Awuah | Student ID: 22440315 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$s = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Record: {$s->studentId}, {$s->getName()}\n";
echo "Average with no scores: {$s->getAverage()}\n";

$tests = [['DCIT 201', 85], ['DCIT 203', 72.5], ['MATH 223', 44], ['DCIT 205', 105],
          ['DCIT 207', -1], ['DCIT 201', 60], ['dcit201', 70]];
foreach ($tests as [$code, $score]) {
    echo "Add $code ($score): " . ($s->addScore($code, $score) ? 'added' : 'rejected') . "\n";
}
echo "Courses: {$s->getCourseCount()}\n";
echo "DCIT 201 score: {$s->getScore('DCIT 201')}\n";
echo "Average: {$s->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "$code grade: {$s->getGrade($code)}\n";
}

try { $s->setName('   '); } catch (InvalidArgumentException $e) { echo "Empty name: {$e->getMessage()}\n"; }
try { new StudentRecord('123', 'Kofi'); } catch (InvalidArgumentException $e) { echo "Bad ID: {$e->getMessage()}\n"; }
try { echo $s->scores['DCIT 201']; } catch (Error $e) { echo "Outside access: {$e->getMessage()}\n"; }
try { $s->studentId = '87654321'; } catch (Error $e) { echo "Change ID: {$e->getMessage()}\n"; }
