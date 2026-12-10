<?php

/*******************************************************************\
|* Author: Djordje Jocic                                           *|
|* Year: 2026                                                      *|
|* License: MIT License (MIT)                                      *|
|* =============================================================== *|
|* Personal Website: http://www.djordjejocic.com/                  *|
|* =============================================================== *|
|* Permission is hereby granted, free of charge, to any person     *|
|* obtaining a copy of this software and associated documentation  *|
|* files (the "Software"), to deal in the Software without         *|
|* restriction, including without limitation the rights to use,    *|
|* copy, modify, merge, publish, distribute, sublicense, and/or    *|
|* sell copies of the Software, and to permit persons to whom the  *|
|* Software is furnished to do so, subject to the following        *|
|* conditions.                                                     *|
|* --------------------------------------------------------------- *|
|* The above copyright notice and this permission notice shall be  *|
|* included in all copies or substantial portions of the Software. *|
|* --------------------------------------------------------------- *|
|* THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, *|
|* EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES *|
|* OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND        *|
|* NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT     *|
|* HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,    *|
|* WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, RISING     *|
|* FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR   *|
|* OTHER DEALINGS IN THE SOFTWARE.                                 *|
\*******************************************************************/

namespace Jocic\Encoders;

use Jocic\Encoders\BaseCore;

/**
 * <i>Base32</i> class is used for encoding data using <i>Base32</i>
 * encoding scheme per <i>RFC 4648</i> specification.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Base32 extends BaseCore
{
    /******************\
    |* CORE CONSTANTS *|
    \******************/
    
    /**
     * Encoding map used to simplify implementation of the encoding scheme.
     * 
     * Keys represent number of bytes that should be processed within
     * a single cycle, e.g. 5 for 5 bytes and 8 indices.
     * 
     * First field represents the number of steps, second the magnitude of
     * the binary shift operation, and third the direction of the shift.
     * 
     * Positive direction represents right shift and vice versa.
     * 
     * @var    array
     * @access protected
     */
    protected const array ENCODING_MAP = [
        1 => [ 2, [  3,  2                       ], [ 1, 0                   ] ],
        2 => [ 4, [ 11,  6,  1,  4               ], [ 1, 1, 1, 0             ] ],
        3 => [ 5, [ 19, 14,  9,  4,  1           ], [ 1, 1, 1, 1, 0          ] ],
        4 => [ 7, [ 27, 22, 17, 12,  7,  2, 3    ], [ 1, 1, 1, 1, 1, 1, 0    ] ],
        5 => [ 8, [ 35, 30, 25, 20, 15, 10, 5, 0 ], [ 1, 1, 1, 1, 1, 1, 1, 1 ] ]
    ];
    
    /**
     * Decoding map used to simplify implementation of the decoding scheme.
     * 
     * Keys represent number of octets that should be processed within
     * a single cycle, e.g. 8 for 8 indices and 5 bytes.
     * 
     * First field represents the number of steps, second the magnitude of
     * the binary shift operation, and third the direction of the shift.
     * 
     * Positive direction represents right shift and vice versa.
     * 
     * @var    array
     * @access protected
     */
    protected const array DECODING_MAP = [
        1 => [ 1, [  3               ], [ 0             ] ],
        2 => [ 1, [  2               ], [ 1             ] ],
        3 => [ 2, [  7,  1           ], [ 1, 0          ] ],
        4 => [ 2, [ 12,  4           ], [ 1, 1          ] ],
        5 => [ 3, [ 17,  9,  1       ], [ 1, 1, 1       ] ],
        6 => [ 3, [ 22, 14,  6       ], [ 1, 1, 1       ] ],
        7 => [ 4, [ 27, 19, 11, 3    ], [ 1, 1, 1, 1    ] ],
        8 => [ 5, [ 32, 24, 16, 8, 0 ], [ 1, 1, 1, 1, 1 ] ]
    ];
    
    /******************\
    |* CORE VARIABLES *|
    \******************/
    
    /**
     * Array containing characters of the encoding table for
     * <i>Base32</i> per <i>RFC 4648</i> specifications.
     * 
     * <strong>Note:</strong> Review page 8 of the RFC specification.
     * 
     * @var    array
     * @access protected
     */
    protected array $table = [
        "A", "B", "C", "D", "E", "F", "G", "H", "I",
        "J", "K", "L", "M", "N", "O", "P", "Q", "R",
        "S", "T", "U", "V", "W", "X", "Y", "Z", "2",
        "3", "4", "5", "6", "7"
    ];
    
    /**
     * String containing a single character used for padding-purposes per
     * <i>RFC 4648</i> specifications.
     * 
     * Note: Review page 8 of the mentioned document for more information.
     * 
     * @var    string
     * @access protected
     */
    protected string $padding = "=";
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Encodes a provided string to <i>Base32</i> encoding.
     *  
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Input string that needs to be encoded.
     * @return string
     *   Encoded input per RFC specifications.
     */
    public function encode(string $input) : string
    {
        // Step 1 - Encode Input
        
        $n = strlen($input);
        
        $output = "";
        $buffer = 0;
        $queued = 0;
        
        for ($i = 0; $i < $n; $i++)
        {
            $byte = ord($input[$i]);
            
            $buffer <<= 8;
            $buffer  |= $byte;
            
            if (++$queued == 5)
            {
                [ $steps, $shifts, $directions ] = self::ENCODING_MAP[5];
                
                for ($j = 0; $j < $steps; $j++)
                {
                    if ($directions[$j])
                    {
                        $idx = ($buffer >> $shifts[$j]) & 0x1F;
                    }
                    else
                    {
                        $idx = ($buffer << $shifts[$j]) & 0x1F;
                    }
                    
                    $output .= $this->table[$idx];
                }
                
                $buffer = $queued = 0;
            }
        }
        
        if ($queued == 0)
        {
            return $output;
        }
        
        // Step 2 - Handle Remainder
        
        if (!isset(self::ENCODING_MAP[$queued]))
        {
            throw new \Exception("Fatal error");
        }
        
        $m = strlen($output);
        
        [ $steps, $shifts, $directions ] = self::ENCODING_MAP[$queued];
        
        for ($i = 0; $i < $steps; $i++)
        {
            if ($directions[$i])
            {
                $idx = ($buffer >> $shifts[$i]) & 0x1F;
            }
            else
            {
                $idx = ($buffer << $shifts[$i]) & 0x1F;
            }
            
            $output .= $this->table[$idx];
        }
        
        return str_pad($output, $m + 8, $this->padding);
    }
    
    /**
     * Decodes a provided string from <i>Base32</i> encoding.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Input string that needs to be decoded.
     * @return string
     *   Decoded input per used specifications.
     */
    public function decode(string $input) : string
    {
        // Step 1 - Normalize & Validate Input
        
        $input = $this->normalize($input);
        
        if (!$this->isValid($input))
        {
            throw new \InvalidArgumentException("Invalid input");
        }
        
        // Step 2 - Decode Input
        
        $n = strlen($input);
        
        while ($n > 0 && $input[$n - 1] == $this->padding)
        {
            $n--;
        }
        
        $output = "";
        $buffer = 0;
        $queued = 0;
        
        for ($i = 0; $i < $n; $i++)
        {
            $char = $input[$i];
            $byte = $this->lookup[$char];
            
            $buffer <<= 5;
            $buffer  |= $byte;
            
            if (++$queued == 8)
            {
                [ $steps, $shifts, $directions ] = self::DECODING_MAP[8];
                
                for ($j = 0; $j < $steps; $j++)
                {
                    if ($directions[$j])
                    {
                        $output .= chr(($buffer >> $shifts[$j]) & 0xFF);
                    }
                    else
                    {
                        $output .= chr(($buffer << $shifts[$j]) & 0xFF);
                    }
                }
                
                $buffer = $queued = 0;
            }
        }
        
        if ($queued == 0)
        {
            return $output;
        }
        
        // Step 3 - Handle Remainder
        
        if (!isset(self::DECODING_MAP[$queued]))
        {
            throw new \Exception("Fatal error");
        }
        
        [ $steps, $shifts, $directions ] = self::DECODING_MAP[$queued];
        
        for ($i = 0; $i < $steps; $i++)
        {
            if ($directions[$i])
            {
                $output .= chr(($buffer >> $shifts[$i]) & 0xFF);
            }
            else
            {
                $output .= chr(($buffer << $shifts[$i]) & 0xFF);
            }
        }
        
        return $output;
    }
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    /**
     * Checks if a provided <i>Base32</i> encoding is valid or not.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Encoding that needs to be checked.
     * @return bool
     *   Value <i>TRUE</i> if encoding is valid, and vice versa.
     */
    public function isValid(string $input) : bool
    {
        $input = $this->normalize($input);
        
        return (strlen($input) % 8) == 0 && parent::isValid($input);
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    /**
     * Normalizes the <i>Base32</i> encoding provided as input.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $value
     *   User-provided <i>Base32</i> value.
     * @return string
     *   Normalized <i>Base32</i> value.
     */
    protected function normalize(string $input) : string
    {
        return strtoupper(trim($input));
    }
}
