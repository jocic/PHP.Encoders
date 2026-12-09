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
     * @access private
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
        
        $output = "";
        
        $n = strlen($input);
        
        $val = 0;
        $rem = 0;
        
        $val_shift = 0;
        $rem_shift = 0;
        
        for ($i = 0, $j = 0; $i < $n; $i++, $j = ($j + 1) % 5)
        {
            $chr = $input[$i];
            $val = ord($chr);
            
            $val_shift = 3 + $val_shift;
            $rem_shift = 8 - $val_shift;
            
            $idx = (($rem << $rem_shift) | ($val >> $val_shift)) & 0x1F;
            $rem = ($val & (0xFF >> $rem_shift));
            
            $output .= $this->table[$idx];
            
            if ($j == 1)
            {
                $idx = ($rem >> 1) & 0x1F;
                $rem = ($rem & 0x1);
                
                $val_shift = 1;
                
                $output .= $this->table[$idx];
            }
            else if ($j == 3)
            {
                $idx = ($rem >> 2) & 0x1F;
                $rem = ($rem & 0x3);
                
                $val_shift = 2;
                
                $output .= $this->table[$idx];
            }
            else if ($j == 4)
            {
                $idx = $rem & 0x1F;
                $rem = 0x0;
                
                $val_shift = 0;
                
                $output .= $this->table[$idx];
            }
        }
        
        // Step 2 - Handle Remainder
        
        if ($rem > 0)
        {
            $idx = ($rem << (5 - $val_shift));
            
            $output .= $this->table[$idx];
        }
        
        // Step 3 - Handle Padding
        
        $plen = strlen($output) + (8 - strlen($output) % 8) % 8;
        
        $output = str_pad($output, $plen, $this->padding);
        
        return $output;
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
        
        $output = "";
        
        $n = strlen($input);
        
        for ($i = 7; $i < $n; $i+=8)
        {
            $chr0 = $input[$i - 7];
            $chr1 = $input[$i - 6];
            $chr2 = $input[$i - 5];
            $chr3 = $input[$i - 4];
            $chr4 = $input[$i - 3];
            $chr5 = $input[$i - 2];
            $chr6 = $input[$i - 1];
            $chr7 = $input[$i    ];
            
            $val0 = isset($this->lookup[$chr0]) ? $this->lookup[$chr0] : 0;
            $val1 = isset($this->lookup[$chr1]) ? $this->lookup[$chr1] : 0;
            $val2 = isset($this->lookup[$chr2]) ? $this->lookup[$chr2] : 0;
            $val3 = isset($this->lookup[$chr3]) ? $this->lookup[$chr3] : 0;
            $val4 = isset($this->lookup[$chr4]) ? $this->lookup[$chr4] : 0;
            $val5 = isset($this->lookup[$chr5]) ? $this->lookup[$chr5] : 0;
            $val6 = isset($this->lookup[$chr6]) ? $this->lookup[$chr6] : 0;
            $val7 = isset($this->lookup[$chr7]) ? $this->lookup[$chr7] : 0;
            
            $out0 = chr((($val0      ) << 3) |                ($val1 >> 2));
            $out1 = chr((($val1 & 0x3) << 6) | ($val2 << 1) | ($val3 >> 4));
            $out2 = chr((($val3 & 0xF) << 4) |                ($val4 >> 1));
            $out3 = chr((($val4 & 0x1) << 7) | ($val5 << 2) | ($val6 >> 3));
            $out4 = chr((($val6 & 0x7) << 5) |                ($val7     ));
            
            $output .= $out0;
            $output .= $out1;
            $output .= $out2;
            $output .= $out3;
            $output .= $out4;
        }
        
        // Step 3 - Trim Output
        
        $m  = strlen($output);
        $pc = 0;
        
        for ($i = $n - 1; $i >= 0 && $input[$i] == $this->padding; $i--)
        {
            $pc += ($input[$i] == $this->padding);
        }
        
        $m -= intdiv($pc * 5 + 7, 8);
        
        return substr($output, 0, $m);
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
