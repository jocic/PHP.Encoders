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

use \GMP as GmpValue;
use \BCMath\Number as BcValue;

use \Jocic\Encoders\Interfaces\IntegerInterface;

/**
 * <i>Integer</i> class implements common operations that enable
 * arbitrary precision arithmetics without any external extensions,
 * or it makes use of them if they're available on the system.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Integer implements IntegerInterface
{
    /********************\
    |* ENGINE CONSTANTS *|
    \********************/
    
    /**
     * Constant used for denoting that no external math library
     * should be used during evaluations.
     * 
     * @var    int
     * @access public
     */
    public const int ENGINE_NONE = 0;
    
    /**
     * Constant used for denoting that the external math library
     * <i>GMP</i> should be used during evaluations.
     * 
     * @var    int
     * @access public
     */
    public const int ENGINE_GMP = 1;
    
    /**
     * Constant used for denoting that the external math library
     * <i>BCMath</i> should be used during evaluations.
     * 
     * @var    int
     * @access public
     */
    public const int ENGINE_BCMATH = 2;
    
    /***********************\
    |* OPERATION CONSTANTS *|
    \***********************/
    
    /**
     * Constant used for denoting mathematical operation: <i>ASSIGNMENT</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_ASSIGN = 0;
    
    /**
     * Constant used for denoting mathematical operation: <i>ADDITION</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_ADD = 1;
    
    /**
     * Constant used for denoting mathematical operation: <i>SUBTRACTION</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_SUBTRACT = 2;
    
    /**
     * Constant used for denoting mathematical operation: <i>MULTIPLICATION</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_MULTIPLY = 3;
    
    /**
     * Constant used for denoting mathematical operation: <i>DIVISION</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_DIVIDE = 4;
    
    /**
     * Constant used for denoting mathematical operation: <i>MODULUS</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_MODULO = 5;
    
    /**
     * Constant used for denoting mathematical operation: <i>EXPONENTIATION</i>.
     * 
     * @var    int
     * @access public
     */
    public const int OP_POWER = 6;
    
    /******************\
    |* CORE VARIABLES *|
    \******************/
    
    /**
     * Math extension that should be used during evaluations.
     * 
     * @var    int
     * @access private
     */
    private int $engine = self::ENGINE_NONE;
    
    /**
     * Current <i>GMP</i> number if the <i>GMP</i> extension is used.
     * 
     * <i>https://www.php.net/manual/en/function.gmp-init.php</i>
     * 
     * @var    GmpValue
     * @access private
     */
    private GmpValue|null $gmp_value = null;
    
    /**
     * Current <i>BCMath</i> number if the <i>BCMath</i> extension is used.
     * 
     * <i>https://www.php.net/manual/en/class.bcmath-number.php</i>
     * 
     * @var    BcValue
     * @access private
     */
    private BcValue|null $bc_value = null;
    
    /**
     * Current number in decimal string format if no extension is used.
     * 
     * @var    string
     * @access private
     */
    private string $value = "";
    
    /*******************\
    |* MAGIC FUNCTIONS *|
    \*******************/
    
    /**
     * Generic PHP constructor for the class <i>Integer</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be assigned during instantiation.
     */
    public function __construct(int|string|Integer $value = 0)
    {
        if (class_exists(GmpValue::class))
        {
            $this->engine = self::ENGINE_GMP;
        }
        else if (class_exists(BcValue::class))
        {
            $this->engine = self::ENGINE_BCMATH;
        }
        
        $this->evaluate(self::OP_ASSIGN, $value);
    }
    
    /**
     * Converts the Integer value to decimal string during casting.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return string
     *   Integer value in decimal format as string.
     */
    public function __toString() : string
    {
        return $this->stringify();
    }
    
    /***************\
    |* GET METHODS *|
    \***************/
    
    /**
     * Returns a value denoting math extension that is currently
     * used during evaluations.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return int
     *   Value denoting currently used external math extension.
     */
    public function getEngine() : int
    {
        return $this->engine;
    }
    
    /***************\
    |* SET METHODS *|
    \***************/
    
    /**
     * Sets the math extension that should be used during evaluations.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int $engine
     *   Value denoting currently used math extension.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function setEngine(int $engine) : self
    {
        // Step 1 - Check Engine Variable
        
        if ($engine == self::ENGINE_GMP && !class_exists(GmpValue::class))
        {
            throw new \InvalidArgumentException("GMP missing");
        }
        else if ($engine == self::ENGINE_BCMATH && !class_exists(BcValue::class))
        {
            throw new \InvalidArgumentException("BCMath missing");
        }
        
        // Step 2 - Assign Engine Variable
        
        switch ($engine)
        {
            case self::ENGINE_GMP:
            case self::ENGINE_BCMATH:
            case self::ENGINE_NONE:
                $this->engine = $engine;
                break;
            default:
                throw new \RuntimeException("Unsupported engine");
        }
        
        return $this->reset();
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Converts the Integer value to decimal string and returns it.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return string
     *   Integer value in decimal format as string.
     */
    public function stringify() : string
    {
        switch ($this->engine)
        {
            case self::ENGINE_GMP:
                return gmp_strval($this->gmp_value, 10);
            case self::ENGINE_BCMATH:
                return (string)$this->bc_value;
            case self::ENGINE_NONE:
                return $this->value;
        }
        
        throw new \LogicException("Unsupported engine");
    }
    
    /**
     * Evaluates the existing value of the <i>Integer</i> class with an
     * another one in the specified operation.
     * 
     * NUM = NUM (op) VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int $op
     *   Operation that should be used during evaluation, ex. <i>OP_ADD</i>.
     * @param int|string|Integer $value
     *   Value that should be used during evaluation, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function evaluate(int $op, int|string|Integer $value) : self
    {
        switch ($this->engine)
        {
            case self::ENGINE_GMP:
                return $this->__evaluate_GMP($op, $value);
            case self::ENGINE_BCMATH:
                return $this->__evaluate_BCMATH($op, $value);
            case self::ENGINE_NONE:
                return $this->__evaluate($op, $value);
        }
        
        throw new \LogicException("Unsupported engine");
    }
    
    /**
     * Assigns the specified value to the <i>Integer</i> class.
     * 
     * NUM = VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be assigned, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function assign(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_ASSIGN, $value);
    }
    
    /**
     * Adds the specified value to the <i>Integer</i> class.
     * 
     * NUM = NUM + VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be added, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function add(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_ADD, $value);
    }
    
    /**
     * Subtracts the specified value from the <i>Integer</i> class.
     * 
     * NUM = NUM - VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be subtracted, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function subtract(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_SUBTRACT, $value);
    }
    
    /**
     * Multiplies the specified value with the <i>Integer</i> class.
     * 
     * NUM = NUM * VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be used in multiplication, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function multiply(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_MULTIPLY, $value);
    }
    
    /**
     * Divides the specified value with the <i>Integer</i> class.
     * 
     * NUM = NUM / VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be used in division, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function divide(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_DIVIDE, $value);
    }
    
    /**
     * Performs the modulus operation on the <i>Integer</i> class.
     * 
     * NUM = NUM % VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be used in the operation, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function modulo(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_MODULO, $value);
    }
    
    /**
     * Performs the exponentiation of the <i>Integer</i> class.
     * 
     * NUM = NUM^VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int|string|Integer $value
     *   Value that should be used in the operation, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function power(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_POWER, $value);
    }
    
    /**
     * Resets the <i>Integer</i> class to <i>0</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return object
     *   Reference to the object calling the method - current object.
     */
    public function reset() : self
    {
        return $this->evaluate(self::OP_ASSIGN, 0);
    }
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    /**
     * Checks if the <i>Integer</i> class is <i>0</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return bool
     *   Value <i>TRUE</i> if the <i>Integer</i> class is <i>0</i>,
     *   and vice versa - <i>FALSE</i> if it is not.
     */
    public function isZero() : bool
    {
        switch ($this->engine)
        {
            case self::ENGINE_GMP:
                return gmp_cmp($this->gmp_value, 0) === 0;
            case self::ENGINE_BCMATH:
                return $this->bc_value->compare(0) === 0;
            case self::ENGINE_NONE:
                return $this->value === "0";
        }
        
        throw new \RuntimeException("Unsupported engine");
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    /**
     * Evaluates the existing value of the <i>Integer</i> class with an
     * another one in the specified operation using the external <i>GMP</i>
     * math extension.
     * 
     * NUM = NUM (op) VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int $op
     *   Operation that should be used during evaluation, ex. <i>OP_ADD</i>.
     * @param int|string|Integer $value
     *   Value that should be used during evaluation, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    private function __evaluate_GMP(int $op, int|string|Integer $value) : self
    {
        if ($value instanceof Integer)
        {
            $value = ($this->engine == $value->engine) ?
                $value->gmp_value : $value->stringify();
        }
        
        switch ($op)
        {
            case self::OP_ASSIGN:
                $this->gmp_value = gmp_abs($value);
                break;
            case self::OP_ADD:
                $this->gmp_value = gmp_add($this->gmp_value, $value);
                break;
            case self::OP_SUBTRACT:
                $this->gmp_value = gmp_sub($this->gmp_value, $value);
                break;
            case self::OP_MULTIPLY:
                $this->gmp_value = gmp_mul($this->gmp_value, $value);
                break;
            case self::OP_DIVIDE:
                $this->gmp_value = gmp_div($this->gmp_value, $value);
                break;
            case self::OP_MODULO:
                $this->gmp_value = gmp_mod($this->gmp_value, $value);
                break;
            case self::OP_POWER:
                $this->gmp_value = gmp_pow($this->gmp_value, $value);
                break;
            default:
                throw new \LogicException("Unsupported operation");
        }
        
        return $this;
    }
    
    /**
     * Evaluates the existing value of the <i>Integer</i> class with an
     * another one in the specified operation using the external <i>BCMath</i>
     * math extension.
     * 
     * NUM = NUM (op) VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int $op
     *   Operation that should be used during evaluation, ex. <i>OP_ADD</i>.
     * @param int|string|Integer $value
     *   Value that should be used during evaluation, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    private function __evaluate_BCMATH(int $op, int|string|Integer $value) : self
    {
        if ($value instanceof Integer)
        {
            $value = ($this->engine == $value->engine) ?
                $value->bc_value : $value->stringify();
        }
        
        switch ($op)
        {
            case self::OP_ASSIGN: {
                
                $this->bc_value = new BcValue($value);
                
                if ($this->bc_value->bccomp(0) === -1)
                {
                    $this->bc_value = $this->bc_value->mul(-1);
                }
                
            } break;
            
            case self::OP_ADD:
                $this->bc_value = $this->bc_value->add($value);
                break;
            case self::OP_SUBTRACT:
                $this->bc_value = $this->bc_value->sub($value);
                break;
            case self::OP_MULTIPLY:
                $this->bc_value = $this->bc_value->mul($value);
                break;
            case self::OP_DIVIDE:
                $this->bc_value = $this->bc_value->div($value);
                break;
            case self::OP_MODULO:
                $this->bc_value = $this->bc_value->mod($value);
                break;
            case self::OP_POWER:
                $this->bc_value = $this->bc_value->pow($value);
                break;
            default:
                throw new \LogicException("Unsupported operation");
        }
        
        return $this;
    }
    
    /**
     * Evaluates the existing value of the <i>Integer</i> class with an
     * another one in the specified operation using local implementation
     * of arbitrary precision arithemtics.
     * 
     * NUM = NUM (op) VALUE
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param int $op
     *   Operation that should be used during evaluation, ex. <i>OP_ADD</i>.
     * @param int|string|Integer $value
     *   Value that should be used during evaluation, ex. <i>0xAABBCC</i>.
     * @return object
     *   Reference to the object calling the method - current object.
     */
    private function __evaluate(int $op, int|string|Integer $value) : self
    {
        $value = $this->__normalize($value);
        
        switch ($op)
        {
            case self::OP_ASSIGN:
                $this->value = $value;
                break;
            case self::OP_ADD:
                $this->value = $this->__add($this->value, $value);
                break;
            case self::OP_SUBTRACT:
                $this->value = $this->__subtract($this->value, $value);
                break;
            case self::OP_MULTIPLY:
                $this->value = $this->__multiply($this->value, $value);
                break;
            default:
                throw new \LogicException("Unsupported operation");
        }
        
        return $this;
    }
    
    /**
     * Normalizes the provided number, converting it to a decimal string.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $value
     *   Value that should be normalized, ex. <i>0xAABBCC</i>.
     * @return object
     *   Normalized value of the provided number, ex. <i>11189196</i>
     *   for <i>0xAABBCC</i>.
     */
    private function __normalize(int|string|Integer $value) : string
    {
        if (is_integer($value))
        {
            $value = $this->__normalize_INT($value);
        }
        else if (is_string($value))
        {
            $value = $this->__normalize_STRING($value);
        }
        else
        {
            $value = $value->stringify();
        }
        
        return $value;
    }
    
    /**
     * Helper normalization method for the <i>INT</i> data type.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $value
     *   Value that should be normalized, ex. <i>170</i>.
     * @return object
     *   Normalized value of the provided number.
     */
    private function __normalize_INT(int $value) : string
    {
        return strval(abs($value));
    }
    
    /**
     * Helper normalization method for the <i>STRING</i> data type.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $value
     *   Value that should be normalized, ex. <i>0xAA</i>.
     * @return object
     *   Normalized value of the provided number.
     */
    private function __normalize_STRING(string $value) : string
    {
        $value = strtolower($value);
        
        if (str_starts_with($value, "0x"))
        {
            return $this->__convert_HEX2DEC($value);
        }
        else if (str_starts_with($value, "0"))
        {
            return $this->__convert_OCT2DEC($value);
        }
        else
        {
            $value = ltrim($value, "-0");
        
            return ($value == "") ? "0" : $value;
        }
    }
    
    /**
     * Implementation of the arbitrary precision addition.
     * 
     * RES = NUM1 + NUM2
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $num1
     *   First number that should be used in the operation.
     * @param string $num2
     *   Second number that should be used in the operation.
     * @return string
     *   Addition result in decimal string format.
     */
    private function __add(string $num1, string $num2) : string
    {
        $l = strlen($num1);
        $m = strlen($num2);
        $n = $l + $m;
        
        $result = array_fill(0, $n, 0);
        
        for ($i = $l - 1, $j = $m - 1, $k = $n - 1; $k > 0; $i--, $j--, $k--)
        {
            $x = ($i >= 0) ? intval($num1[$i]) : 0;
            $y = ($j >= 0) ? intval($num2[$j]) : 0;
            
            $carry = $result[$k];
            
            $z = $x + $y + $carry;
            
            $result[$k    ] = $z % 10;
            $result[$k - 1] = intdiv($z, 10);
        }
        
        $result = ltrim(implode($result), "0");
        
        return ($result == "") ? "0" : $result;
    }
    
    /**
     * Implementation of the arbitrary precision subtraction.
     * 
     * RES = NUM1 - NUM2
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $num1
     *   First number that should be used in the operation.
     * @param string $num2
     *   Second number that should be used in the operation.
     * @return string
     *   Subtraction result in decimal string format.
     */
    private function __subtract(string $num1, string $num2) : string
    {
        $l = strlen($num1);
        $m = strlen($num2);
        $n = $l + $m;
        
        $result   = array_fill(0, $n, 0);
        $negative = 0;
        
        for ($i = $l - 1, $j = $m - 1, $k = $n - 1; $k > 0; $i--, $j--, $k--)
        {
            $x = ($i >= 0) ? intval($num1[$i]) : 0;
            $y = ($j >= 0) ? intval($num2[$j]) : 0;
            
            $borrow   = $result[$k];
            $negative = 0;
            
            $z = $x - $y - $borrow;
            
            if ($z < 0)
            {
                $z = 10 + $z;
                
                $result[$k - 1] = $negative = 1;
            }
            
            $result[$k] = $z;
        }
        
        $result = ltrim(implode($result), "0");
        
        return ($result == "" || $negative) ? "0" : $result;
    }
    
    /**
     * Implementation of the arbitrary precision multiplication.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @param string $num1
     *   First number that should be used in the operation.
     * @param string $num2
     *   Second number that should be used in the operation.
     * @return string
     *   Multiplication result in decimal string format.
     */
    private function __multiply(string $num1, string $num2) : string
    {
        $total = "";
        
        $n = strlen($num1);
        $m = strlen($num2);
        $l = 0;
        
        $addends = [];
        
        for ($i = $m - 1; $i >= 0; $i--)
        {
            $x = intval($num2[$i]);
            $z = str_repeat("0", $m - $i - 1);
            
            $carry = 0;
            
            for ($j = $n - 1; $j >= 0; $j--)
            {
                $y = intval($num1[$j]);
                
                $product   = ($x * $y) + $carry;
                $remainder = $product % 10;
                $carry     = intdiv($product, 10);
                
                $z .= strval($remainder);
            }
            
            if ($carry != 0)
            {
                $z .= strval($carry);
            }
            
            $addends[] = $z;
            
            $l = max($l, strlen($z));
        }
        
        // Step 2 - Sum Addends...
        
        $total = "";
        $carry = 0;
        
        for ($i = 0; $i < $l; $i++)
        {
            foreach ($addends as $addend)
            {
                $m = strlen($addend);
                
                if ($i < $m) {
                    $carry += intval($addend[$i]);
                }
            }
            
            $temp = strval($carry);
            
            $total .= $temp[strlen($temp) - 1];
            $carry  = intdiv($carry, 10);
        }
        
        while ($carry != 0)
        {
            $temp = strval($carry);
            
            $total .= $temp[strlen($temp) - 1];
            $carry  = intdiv($carry, 10);
        }
        
        $total = rtrim($total, "0");
        
        return $total ? strrev($total) : "0";
    }
    
    /**
     * Placeholder method...
     */
    private function __convert_HEX2DEC(string $value) : string
    {
        $output = "";
        
        return $output;
    }
    
    /**
     * Placeholder method...
     */
    private function __convert_OCT2DEC(string $value) : string
    {
        $output = "";
        
        return $output;
    }
}
