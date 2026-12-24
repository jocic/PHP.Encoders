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
use Jocic\Encoders\Integer;

/**
 * <i>Base58</i> class is used for encoding data using <i>Base58</i>
 * encoding scheme per <i>IETF Base58</i> draft.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Base58 extends Base
{
    /******************\
    |* CORE CONSTANTS *|
    \******************/
    
    /**
     * Array containing characters of the encoding table
     * for the <i>Base58</i> encoding scheme.
     * 
     * @var    array
     * @access protected
     */
    protected const array TABLE_DEFAULT = [
        "1", "2", "3", "4", "5", "6", "7", "8",
        "9", "A", "B", "C", "D", "E", "F", "G",
        "H", "J", "K", "L", "M", "N", "P", "Q",
        "R", "S", "T", "U", "V", "W", "X", "Y",
        "Z", "a", "b", "c", "d", "e", "f", "g",
        "h", "i", "j", "k", "m", "n", "o", "p",
        "q", "r", "s", "t", "u", "v", "w", "x",
        "y", "z"
    ];
    
    /*****************\
    |* MAGIC METHODS *|
    \*****************/
    
    /**
     * Generic PHP constructor for the class <i>Base58</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    public function __construct()
    {
        $this->setTable(self::TABLE_DEFAULT);
        $this->setPadding("");
        $this->setIndices(2);
        $this->setStrict(true);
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
        
        if ($n != 58)
        {
            throw new \InvalidArgumentException("Invalid table");
        }
        
        return parent::setTable($table);
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Encodes a provided string to <i>Base58</i> encoding.
     *  
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Input string that needs to be encoded.
     * @return string
     *   Encoded input per IETF draft.
     */
    public function encode(string $input) : string
    {
        // Step 1 - Convert Input to Decimal
        
        $n = strlen($input);
        
        $zero_counter = 0;
        $accumulator  = new Integer();
        
        $encoding_flag = false;
        
        for ($i = 0; $i < $n; $i++)
        {
            $byte = ord($input[$i]);
            
            if ($byte == 0 && !$encoding_flag)
            {
                $zero_counter++;
            }
            else {
                $encoding_flag = true;
            }
            
            $accumulator->multiplyValue(256)->addValue($byte);
        }
        
        // Step 2 - Find Remainders
        
        $remainders = [];
        
        while (!$accumulator->isZero())
        {
            $remainder = new Integer($accumulator)
                ->modValue(58);
            
            $accumulator->divideValue(58);
            
            $remainders[] = $remainder;
        }
        
        // Step 3 - Build Encoding
        
        $output = str_repeat("1", $zero_counter);
        
        for ($i = count($remainders) - 1; $i >= 0; $i--)
        {
            $remainder = $remainders[$i];
            
            $idx = ($remainder->getValue());
            
            $output .= $this->table[$idx];
        }
        
        return $output;
    }
    
    /**
     * Decodes a provided string from <i>Base58</i> encoding.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Input string that needs to be decoded.
     * @return string
     *   Decoded input per IETF draft.
     */
    public function decode(string $input) : string
    {
        // Step 1 - Convert Input to Decimal
        
        $n = strlen($input);
        
        $output      = "";
        $accumulator = new Integer();
        
        for ($i = 0; $i < $n; $i++)
        {
            $char = $input[$i];
            $byte = $this->lookup[$char];
            
            $increment = (new Integer(58))
                ->powValue($n - $i - 1)->multiplyValue($byte);
            
            $accumulator->addValue($increment);
        }
        
        // Step 2 - Generate Decoded Value
        
        while (!$accumulator->isZero())
        {
            $byte = (new Integer($accumulator))->modValue(256);
            
            $output .= chr($byte->getValue());
            
            $accumulator->divideValue(256);
        }
        
        return strrev($output);
    }
}
