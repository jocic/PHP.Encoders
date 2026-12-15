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

namespace Jocic\Encoders\Base;

use Jocic\Encoders\Base;

/**
 * <i>Base64</i> class is used for encoding data using <i>Base64</i>
 * encoding scheme per <i>RFC 4648</i> specification.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Base64 extends Base
{
    
    /**
     * Encoding map used to simplify implementation of the encoding scheme.
     * 
     * Keys represent number of bytes that should be processed within
     * a single cycle, e.g. 3 for 3 bytes and 4 indices.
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
        1 => [ 2, [  2,  4         ], [ 1, 0       ] ],
        2 => [ 3, [ 10,  4,  2     ], [ 1, 1, 0    ] ],
        3 => [ 4, [ 18, 12,  6,  0 ], [ 1, 1, 1, 1 ] ]
    ];
    
    /**
     * Decoding map used to simplify implementation of the decoding scheme.
     * 
     * Keys represent number of indices that should be processed within
     * a single cycle, e.g. 4 for 4 indices and 3 bytes.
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
        1 => [ 1, [  2       ], [ 0      ] ],
        2 => [ 1, [  4       ], [ 1      ] ],
        3 => [ 2, [ 10, 2    ], [ 1, 1   ] ],
        4 => [ 3, [ 16, 8, 0 ], [ 1, 1, 1] ]
    ];
    
    /*********************\
    |* VARIANT CONSTANTS *|
    \*********************/
    
    /**
     * Code representing generic <i>Base64</i> variant.
     * 
     * @var    int
     * @access public
     */
    public const int VARIANT_DEFAULT = 0;
    
    /**
     * Array containing characters of the encoding table
     * for the generic <i>Base64</i> variant.
     * 
     * @var    array
     * @access protected
     */
    protected const array TABLE_DEFAULT = [
        "A", "B", "C", "D", "E", "F", "G", "H", "I",
        "J", "K", "L", "M", "N", "O", "P", "Q", "R",
        "S", "T", "U", "V", "W", "X", "Y", "Z", "a",
        "b", "c", "d", "e", "f", "g", "h", "i", "j",
        "k", "l", "m", "n", "o", "p", "q", "r", "s",
        "t", "u", "v", "w", "x", "y", "z", "0", "1",
        "2", "3", "4", "5", "6", "7", "8", "9", "+",
        "/"
    ];
    
    /**
     * Code representing <i>Base64-Url</i> variant.
     * 
     * @var    int
     * @access public
     */
    public const int VARIANT_URL = 1;
    
    /**
     * Array containing characters of the encoding table
     * for the generic <i>Base64-Url</i> variant.
     * 
     * @var    array
     * @access protected
     */
    protected const array TABLE_URL = [
        "A", "B", "C", "D", "E", "F", "G", "H", "I",
        "J", "K", "L", "M", "N", "O", "P", "Q", "R",
        "S", "T", "U", "V", "W", "X", "Y", "Z", "a",
        "b", "c", "d", "e", "f", "g", "h", "i", "j",
        "k", "l", "m", "n", "o", "p", "q", "r", "s",
        "t", "u", "v", "w", "x", "y", "z", "0", "1",
        "2", "3", "4", "5", "6", "7", "8", "9", "-",
        "_"
    ];
    
    /******************\
    |* CORE VARIABLES *|
    \******************/
    
    /**
     * Array containing available variants of the encoding scheme.
     * 
     * @var    array
     * @access protected
     */
    protected array $variants = [
        0 => "RFC4648 (Generic)",
        1 => "RFC4648 (Url)"
    ];
    
    /*****************\
    |* MAGIC METHODS *|
    \*****************/
    
    /**
     * Generic PHP constructor for the class <i>Base64</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    public function __construct()
    {
        $this->setVariant_0();
    }
    
    /***************\
    |* SET METHODS *|
    \***************/
    
    /**
     * Sets an array containing characters of the encoding table.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param array $table
     *   Array containing characters of the encoding table.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function setTable(array $table) : self
    {
        $n = count($table);
        
        if ($n != 64)
        {
            throw new \InvalidArgumentException("Invalid table");
        }
        
        return parent::setTable($table);
    }
    
    /**
     * Reconfigures the encoder when a variant of the encoding scheme
     * is changed to <i>RFC4648 (Generic)</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    protected function setVariant_0() : void
    {
        $this->setTable(self::TABLE_DEFAULT);
        $this->setPadding("=");
        $this->setIndices(4);
        $this->setStrict(true);
    }
    
    /**
     * Reconfigures the encoder when a variant of the encoding scheme
     * is changed to <i>RFC4648 (URL)</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    protected function setVariant_1() : void
    {
        $this->setTable(self::TABLE_URL);
        $this->setPadding("=");
        $this->setIndices(4);
        $this->setStrict(false);
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Encodes a provided string to <i>Base64</i> encoding.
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
            
            if (++$queued == 3)
            {
                [ $steps, $shifts, $directions ] = self::ENCODING_MAP[3];
                
                for ($j = 0; $j < $steps; $j++)
                {
                    $idx = ($buffer >> $shifts[$j]) & 0x3F;
                    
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
            throw new \RuntimeException("Fatal error");
        }
        
        $m = strlen($output);
        
        [ $steps, $shifts, $directions ] = self::ENCODING_MAP[$queued];
        
        for ($i = 0; $i < $steps; $i++)
        {
            if ($directions[$i])
            {
                $idx = ($buffer >> $shifts[$i]) & 0x3F;
            }
            else
            {
                $idx = ($buffer << $shifts[$i]) & 0x3F;
            }
            
            $output .= $this->table[$idx];
        }
        
        if ($this->strict)
        {
            return str_pad($output, $m + 4, $this->padding);
        }
        
        return $output;
    }
    
    /**
     * Decodes a provided string from <i>Base64</i> encoding.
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
            
            $buffer <<= 6;
            $buffer  |= $byte;
            
            if (++$queued == 4)
            {
                [ $steps, $shifts, $directions ] = self::DECODING_MAP[4];
                
                for ($j = 0; $j < $steps; $j++)
                {
                    $output .= chr(($buffer >> $shifts[$j]) & 0xFF);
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
            throw new \RuntimeException("Fatal error");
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
}
