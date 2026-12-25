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

namespace Jocic\Encoders\Interfaces;

/**
 * <i>IntegerInterface</i> is used to enforce implementation
 * of core methods of the <i>Integer</i> class.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
interface IntegerInterface
{
    /***************\
    |* GET METHODS *|
    \***************/
    
    public function getValue() : string;
    public function getLimbs() : array;
    
    /***************\
    |* SET METHODS *|
    \***************/
    
    public function setValue(string $value) : self;
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    public function evaluate(int $op, string $value) : self;
    
    public function addValue(string $value) : self;
    public function subtractValue(string $value) : self;
    public function multiplyValue(string $value) : self;
    public function divideValue(string $value) : self;
    public function modValue(string $value) : self;
    public function powValue(string $value) : self;
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    public function isZero() : bool;
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    public function resetValue() : self;
}
