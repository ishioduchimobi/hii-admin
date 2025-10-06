<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Generate a unique number based on the given ID and length.
     *
     * @param int $id
     * @param int $length
     * @return string
     */
    public function generateNumber($id, $length = 10) {
        $idStr = (string) $id;
        $idDigits = str_split($idStr);
        $idLength = count($idDigits);

        if ($idLength >= $length) {
            // Slice ID digits if it's longer than total length
            $idDigits = array_slice($idDigits, 0, $length);
            $idLength = count($idDigits);
        }

        $randLength = $length - $idLength;
        $randDigits = [];

        for ($i = 0; $i < $randLength; ++$i) {
            $randDigits[] = (string) random_int(0, 9);
        }

        // Merge and shuffle random digits with ID digits
        $finalDigits = array_merge($randDigits, $idDigits);
        shuffle($finalDigits);

        return implode('', $finalDigits);
    }


    public function generateNumberText($id, $text, $totalLength = 10) {
        $idStr = (string) $id;
        $idDigits = str_split($idStr);
        $idLength = count($idDigits);

        if (strlen($text) < 2) {
            throw new \Exception('$text must be at least two characters long');
        }

        if ($idLength >= $totalLength) {
            // If ID is too long, trim it or hash it
            $idDigits = array_slice($idDigits, 0, $totalLength);
            $idLength = count($idDigits);
        }

        $codeChars = [];
        $max = strlen($text) - 1;

        // Fill in the rest with random characters
        $remainingLength = $totalLength - $idLength;
        for ($i = 0; $i < $remainingLength; ++$i) {
            $codeChars[] = $text[random_int(0, $max)];
        }

        // Merge and shuffle digits of ID into the random characters
        $finalChars = array_merge($codeChars, $idDigits);
        shuffle($finalChars);

        return implode('', $finalChars);
    }

    public function addTime($time, $desired, $number)
    {
        
        switch ($desired) {
            case 'hour':
            case 'hours':
                return $time + ($number * 60 * 60); // 1 hour = 3600 seconds

            case 'minute':
            case 'minutes':
                return $time + ($number * 60); // 1 minute = 60 seconds

            case 'second':
            case 'seconds':
                return $time + $number;

            default:
                return false;
        }
    }

}
