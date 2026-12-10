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
                $idx0 = ($buffer >> 35) & 0x1F;
                $idx1 = ($buffer >> 30) & 0x1F;
                $idx2 = ($buffer >> 25) & 0x1F;
                $idx3 = ($buffer >> 20) & 0x1F;
                $idx4 = ($buffer >> 15) & 0x1F;
                $idx5 = ($buffer >> 10) & 0x1F;
                $idx6 = ($buffer >>  5) & 0x1F;
                $idx7 = ($buffer      ) & 0x1F;
                
                $out0 = $this->table[$idx0];
                $out1 = $this->table[$idx1];
                $out2 = $this->table[$idx2];
                $out3 = $this->table[$idx3];
                $out4 = $this->table[$idx4];
                $out5 = $this->table[$idx5];
                $out6 = $this->table[$idx6];
                $out7 = $this->table[$idx7];
                
                $output .= ($out0 . $out1 . $out2 . $out3 .
                    $out4 . $out5 . $out6 . $out7);
                
                $buffer = $queued = 0;
            }
        }
        
        if ($queued == 0)
        {
            return $output;
        }
        
        // Step 2 - Handle Remainder
        
        $m = strlen($output);
        
        if ($queued == 1)
        {
            $m += 8;
            
            $idx0 = ($buffer >> 3)  & 0x1F;
            $idx1 = ($buffer << 2)  & 0x1F;
            
            $out0 = $this->table[$idx0];
            $out1 = $this->table[$idx1];
            
            $output .= ($out0 . $out1);
        }
        else if ($queued == 2)
        {
            $m += 8;
            
            $idx0 = ($buffer >> 11)  & 0x1F;
            $idx1 = ($buffer >>  6)  & 0x1F;
            $idx2 = ($buffer >>  1)  & 0x1F;
            $idx3 = ($buffer <<  4)  & 0x1F;
            
            $out0 = $this->table[$idx0];
            $out1 = $this->table[$idx1];
            $out2 = $this->table[$idx2];
            $out3 = $this->table[$idx3];
            
            $output .= ($out0 . $out1 . $out2 . $out3);
        }
        else if ($queued == 3)
        {
            $m += 8;
            
            $idx0 = ($buffer >> 19)  & 0x1F;
            $idx1 = ($buffer >> 14)  & 0x1F;
            $idx2 = ($buffer >>  9)  & 0x1F;
            $idx3 = ($buffer >>  4)  & 0x1F;
            $idx4 = ($buffer <<  1)  & 0x1F;
            
            $out0 = $this->table[$idx0];
            $out1 = $this->table[$idx1];
            $out2 = $this->table[$idx2];
            $out3 = $this->table[$idx3];
            $out4 = $this->table[$idx4];
            
            $output .= ($out0 . $out1 . $out2 . $out3 . $out4);
        }
        else if ($queued == 4)
        {
            $m += 8;
            
            $idx0 = ($buffer >> 27)  & 0x1F;
            $idx1 = ($buffer >> 22)  & 0x1F;
            $idx2 = ($buffer >> 17)  & 0x1F;
            $idx3 = ($buffer >> 12)  & 0x1F;
            $idx4 = ($buffer >>  7)  & 0x1F;
            $idx5 = ($buffer >>  2)  & 0x1F;
            $idx6 = ($buffer <<  3)  & 0x1F;
            
            $out0 = $this->table[$idx0];
            $out1 = $this->table[$idx1];
            $out2 = $this->table[$idx2];
            $out3 = $this->table[$idx3];
            $out4 = $this->table[$idx4];
            $out5 = $this->table[$idx5];
            $out6 = $this->table[$idx6];
            
            $output .= ($out0 . $out1 . $out2 . $out3 . $out4 . $out5 . $out6);
        }
        else
        {
            throw new \Exception("Fatal error");
        }
        
        return str_pad($output, $m, $this->padding);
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
                $out0 = chr(($buffer >> 32) & 0xFF);
                $out1 = chr(($buffer >> 24) & 0xFF);
                $out2 = chr(($buffer >> 16) & 0xFF);
                $out3 = chr(($buffer >>  8) & 0xFF);
                $out4 = chr(($buffer      ) & 0xFF);
                
                $output .= ($out0 . $out1 . $out2 . $out3 . $out4);
                
                $buffer = $queued = 0;
            }
        }
        
        if ($queued == 0)
        {
            return $output;
        }
        
        // Step 3 - Handle Remainder
        
        if ($queued == 1)
        {
            $out0 = chr(($buffer << 3) & 0xFF);
            
            $output .= $out0;
        }
        else if ($queued == 2)
        {
            $out0 = chr(($buffer >> 2) & 0xFF);
            
            $output .= $out0;
        }
        else if ($queued == 3)
        {
            $out0 = chr(($buffer >> 7) & 0xFF);
            $out1 = chr(($buffer << 1) & 0xFF);
            
            $output .= ($out0 . $out1);
        }
        else if ($queued == 4)
        {
            $out0 = chr(($buffer >> 12) & 0xFF);
            $out1 = chr(($buffer >>  4) & 0xFF);
            
            $output .= ($out0 . $out1);
        }
        else if ($queued == 5)
        {
            $out0 = chr(($buffer >> 17) & 0xFF);
            $out1 = chr(($buffer >>  9) & 0xFF);
            $out2 = chr(($buffer >>  1) & 0xFF);
            
            $output .= ($out0 . $out1 . $out2);
        }
        else if ($queued == 6)
        {
            $out0 = chr(($buffer >> 22) & 0xFF);
            $out1 = chr(($buffer >> 14) & 0xFF);
            $out2 = chr(($buffer >>  6) & 0xFF);
            
            $output .= ($out0 . $out1 . $out2);
        }
        else if ($queued == 7)
        {
            $out0 = chr(($buffer >> 27) & 0xFF);
            $out1 = chr(($buffer >> 19) & 0xFF);
            $out2 = chr(($buffer >> 11) & 0xFF);
            $out3 = chr(($buffer >>  3) & 0xFF);
            
            $output .= ($out0 . $out1 . $out2 . $out3);
        }
        else
        {
            throw new \Exception("Fatal error");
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
