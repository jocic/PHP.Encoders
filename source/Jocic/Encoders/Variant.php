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

use Jocic\Encoders\Interfaces\VariantInterface;

/**
 * <i>Variant</i> class implements common methods shared across
 * encoding implementations with variants.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Variant implements VariantInterface
{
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
        0 => "Default"
    ];
    
    /**
     * Code of the currently selected encoding variant, ex. <i>1</i> for
     * the <i>Hex</i> variant of the Base32 encoding scheme.
     * 
     * @var    int
     * @access protected
     */
    protected int $variant = 0;
    
    /***************\
    |* GET METHODS *|
    \***************/
    
    /**
     * Returns an array containing available variants of the encoding scheme.
     * 
     * $variants = [
     *     0 => "Default",
     *     1 => "Hex"
     * ];
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return array
     *   Array containing available variants of the encoding scheme.
     */
    public function getVariants() : array
    {
        return $this->variants;
    }
    
    /**
     * Code of the currently selected encoding variant, ex. <i>1</i> for
     * the <i>Hex</i> variant of the Base32 encoding scheme.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return int
     *   Code of the currently selected encoding variant.
     */
    public function getVariant() : int
    {
        return $this->variant;
    }
    
    /***************\
    |* SET METHODS *|
    \***************/
    
    /**
     * Code of the currently selected encoding variant, ex. <i>1</i> for
     * the <i>Hex</i> variant of the Base32 encoding scheme.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int
     *   Code of the encoding variant that should be used.
     * @return
     *   Reference to the object calling the method - current object.
     */
    public function setVariant(int $variant) : self
    {
        if (!array_key_exists($variant, $this->variants))
        {
            throw new \InvalidArgumentException("Invalid code");
        }
        
        $callable = [ $this, "setVariant_$variant" ];
        
        if (!is_callable($callable))
        {
            throw new \RuntimeException("Missing callable");
        }
        
        call_user_func($callable);
        
        $this->variant = $variant;
        
        return $this;
    }
}
