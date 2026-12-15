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

use Jocic\Encoders\Interfaces\BaseInterface;

/**
 * <i>Base</i> class implements common methods shared across
 * all <i>Base Encoding</i> implementations.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Base extends Variant implements BaseInterface
{
    /******************\
    |* CORE VARIABLES *|
    \******************/
    
    /**
     * Array containing characters of the encoding table.
     * 
     * @var    array
     * @access protected
     */
    protected array $table = [];
    
    /**
     * Array containing values of the lookup table used for decoding.
     * 
     * @var    array
     * @access protected
     */
    protected array $lookup = [];
    
    /**
     * Single character used for padding-purposes in an encoding scheme.
     * 
     * @var    string
     * @access protected
     */
    protected string $padding = "";
    
    /**
     * Number of indices a full encoding block should have.
     * 
     * @var    bool
     * @access protected
     */
    protected int $indices = 0;
    
    /**
     * Flag used to denote whether padding enforcment is strict or not.
     * 
     * @var    bool
     * @access protected
     */
    protected bool $strict = true;
    
    /*******************\
    |* MAGIC FUNCTIONS *|
    \*******************/
    
    /**
     * Generic PHP constructor for the class <i>BaseCore</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    public function __construct()
    {
        $this->lookup = array_flip($this->table);
    }
    
    /***************\
    |* GET METHODS *|
    \***************/
    
    /**
     * Returns an array containing characters of the encoding table.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return array
     *   Array containing characters of the encoding table.
     */
    public function getTable() : array
    {
        return $this->table;
    }
    
    /**
     * Returns a string containing a single character used for
     * padding-purposes in an encoding scheme.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return string
     *   Padding character, e.g. <i>=</i>.
     */
    public function getPadding() : string
    {
        return $this->padding;
    }
    
    /**
     * Returns a the number of indices a full encoding block is set to have.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return object
     *   Number of indices a full encoding block should have, e.g. <i>8</i>.
     */
    public function getIndices() : int
    {
        return $this->indices;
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
        // Step 1 - Build Lookup Table
        
        $n = count($table);
        
        $lookup = [];
        
        for ($i = 0; $i < $n; $i++)
        {
            $ch = &$table[$i];
            
            $ch = substr(trim($ch), 0, 1);
            
            if ($ch === "")
            {
                throw new \InvalidArgumentException("Missing character");
            }
            
            if (isset($lookup[$ch]))
            {
                throw new \InvalidArgumentException("Duplicate character");
            }
            
            $lookup[$ch] = $i;
        }
        
        // Step 2 - Check For Padding Character Overlap
        
        if (isset($this->lookup[$this->padding]))
        {
            throw new \InvalidArgumentException("Invalid padding");
        }
        
        // Step 3 - Set Variables
        
        $this->table  = $table;
        $this->lookup = $lookup;
        
        return $this;
    }
    
    /**
     * Sets a string containing a single character used for
     * padding-purposes in an encoding scheme.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $padding
     *   Padding character, e.g. <i>=</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function setPadding(string $padding) : self
    {
        $padding = substr(trim($padding), 0, 1);
        
        if (isset($this->lookup[$padding]))
        {
            throw new \InvalidArgumentException("Invalid padding");
        }
        
        $this->padding = $padding;
        
        return $this;
    }
    
    /**
     * Sets a the number of indices a full encoding block should have.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int $indices
     *   Number of indices a full encoding block should have.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function setIndices(int $indices) : self
    {
        $this->indices = $indices;
        
        return $this;
    }
    
    /**
     * Sets a flag used to denote whether padding enforcment in the
     * implementation should be strict or not.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param bool $strict
     *   Value <i>TRUE</i> for strict padding enforcment, and vice versa.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function setStrict(bool $strict) : self
    {
        $this->strict = $strict;
        
        return $this;
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Encodes a provided string to a desired <i>Base</i> encoding.
     * 
     * <strong>Note:</strong> Placeholder method.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Input string that needs to be encoded.
     * @return
     *   Base-encoded input string.
     */
    public function encode(string $input) : string
    {
        return "";
    }
    
    /**
     * Decodes a provided string from a <i>Base</i> encoding.
     * 
     * <strong>Note:</strong> Placeholder method.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   Input string that needs to be decoded.
     * @return
     *   Base-decoded input string.
     */
    public function decode(string $input) : string
    {
        return "";
    }
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    /**
     * Checks if padding enforcment is strict or not.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return bool
     *   Value <i>TRUE</i> if padding enforcment is strict, and vice versa.
     */
    public function isStrict() : bool
    {
        return $this->strict;
    }
    
    /**
     * Checks if a provided encoding is valid or not.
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
        // Step 1 - Check Input Length
        
        $input = $this->normalize($input);
        
        $n = strlen($input);
        
        if ($this->strict && $this->indices && ($n % $this->indices) != 0)
        {
            return false;
        }
        
        // Step 2 - Check Padding
        
        for ($i = $n - 1; $i >= 0; $i--)
        {
            $ch = $input[$i];
            
            if ($ch === $this->padding)
            {
                $n--; continue;
            }
            
            break;
        }
        
        // Step 3 - Check Encoding
        
        for ($i = 0; $i < $n; $i++)
        {
            $ch = $input[$i];
            
            if (isset($this->lookup[$ch]) === false)
            {
                return false;
            }
        }
        
        return true;
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    /**
     * Normalizes the encoding provided as input.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $input
     *   User-provided encoding.
     * @return string
     *   Normalized encoding.
     */
    protected function normalize(string $input) : string
    {
        return trim($input);
    }
}
