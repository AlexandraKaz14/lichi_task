<?php

function sumFibNumbers(array $matrix): int
{
    if (empty($matrix)) {
        return 0;
    }

    $maxNumber = max(array_map('max', $matrix));

    $fibSeq = [1, 1];
    while (($next = $fibSeq[count($fibSeq) - 1] + $fibSeq[count($fibSeq) - 2]) <= $maxNumber) {
        $fibSeq[] = $next;
    }

    $fibMap = array_flip($fibSeq);

    $sum = 0;
    foreach ($matrix as $row) {
        foreach ($row as $cell) {
            $sum += isset($fibMap[$cell]) ? $cell : 0;
        }
    }

    return $sum;
}
