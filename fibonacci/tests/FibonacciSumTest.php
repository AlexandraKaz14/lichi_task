<?php

use PHPUnit\Framework\TestCase;

class FibonacciSumTest extends TestCase
{
    public function testSumFibNumbersWithSampleInput()
    {
        $input = [
            [399, 9160, 144, 3230, 407, 8875, 1597, 9835],
            [2093, 3279, 21, 9038, 918, 9238, 2592, 7467],
            [3531, 1597, 3225, 153, 9970, 2937, 8, 807],
            [7010, 662, 6005, 4181, 3, 4606, 5, 3980],
            [6367, 2098, 89, 13, 337, 9196, 9950, 5424],
            [7204, 9393, 7149, 8, 89, 6765, 8579, 55],
            [1597, 4360, 8625, 34, 4409, 8034, 2584, 2],
            [920, 3172, 2400, 2326, 3413, 4756, 6453, 8],
            [4914, 21, 4923, 4012, 7960, 2254, 4448, 1]
        ];

        $this->assertEquals(18822, sumFibNumbers($input));
    }

    public function testSumFibNumbersWithEmptyMatrix()
    {
        $input = [];
        $this->assertEquals(0, sumFibNumbers($input));
    }

    public function testSumFibNumbersWithNoFibonacciNumbers()
    {
        $input = [
            [4, 6, 10],
            [7, 9, 11]
        ];
        $this->assertEquals(0, sumFibNumbers($input));
    }

    public function testSumFibNumbersWithSingleFibonacciNumber()
    {
        $input = [
            [4, 5, 10],
            [7, 9, 11]
        ];
        $this->assertEquals(5, sumFibNumbers($input));
    }

    public function testSumFibNumbersWithAllFibonacciNumbers()
    {
        $input = [
            [1, 2, 3],
            [5, 8, 13]
        ];
        $this->assertEquals(1 + 2 + 3 + 5 + 8 + 13, sumFibNumbers($input));
    }

    public function testSumFibNumbersWithLargeFibonacciNumber()
    {
        $input = [
            [10946, 317811],
            [832040, 2178309]
        ];
        $this->assertEquals(10946 + 317811 + 832040 + 2178309, sumFibNumbers($input));
    }
}