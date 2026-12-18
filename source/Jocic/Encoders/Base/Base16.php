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
 * <i>Base16</i> class is used for encoding data using <i>Base16</i>
 * encoding scheme per <i>RFC 4648</i> specification.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Base16 extends Base
{
    /******************\
    |* CORE CONSTANTS *|
    \******************/
    
    /**
     * Array containing characters of the encoding table
     * for the <i>Base16</i> encoding scheme.
     * 
     * @var    array
     * @access protected
     */
    protected const array TABLE_DEFAULT = [
        "0", "1", "2", "3", "4", "5", "6", "7",
        "8", "9", "A", "B", "C", "D", "E", "F"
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
        0 => "RFC4648 (Generic)"
    ];
    
    /*****************\
    |* MAGIC METHODS *|
    \*****************/
    
    /**
     * Generic PHP constructor for the class <i>Base32</i>.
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
        
        if ($n != 16)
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
        $this->setPadding("");
        $this->setIndices(2);
        $this->setStrict(true);
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Encodes a provided string to <i>Base16</i> encoding.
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
        $output = "";
        
        $n = strlen($input);
        $m = count($this->table);
        
        for ($i = 0; $i < $n; $i++)
        {
            $byte = ord($input[$i]);
            
            $idx0 = ($byte     ) & 0xF;
            $idx1 = ($byte >> 4) & 0xF;
            
            $out0 = $this->table[$idx0];
            $out1 = $this->table[$idx1];
            
            $output .= $out1;
            $output .= $out0;
        }
        
        return $output;
    }
    
    /**
     * Decodes a provided string from <i>Base16</i> encoding.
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
        
        $output = "";
        
        $n = strlen($input);
        
        for ($i = 1; $i < $n; $i+=2)
        {
            $char0 = $input[$i - 1];
            $char1 = $input[$i    ];
            
            $byte0 = $this->lookup[$char0];
            $byte1 = $this->lookup[$char1];
            
            $output .= chr(($byte0 << 4) | $byte1);
        }
        
        return $output;
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    /**
     * Normalizes the <i>Base16</i> encoding provided as input.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   User-provided <i>Base16</i> encoding.
     * @return string
     *   Normalized <i>Base16</i> encoding.
     */
    protected function normalize(string $input) : string
    {
        return strtoupper(trim($input));
    }
}
