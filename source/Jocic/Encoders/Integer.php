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

class Integer implements IntegerInterface
{
    /********************\
    |* ENGINE CONSTANTS *|
    \********************/
    
    public const int ENGINE_NONE = 0;
    
    public const int ENGINE_GMP = 1;
    
    public const int ENGINE_BCMATH = 2;
    
    /***********************\
    |* OPERATION CONSTANTS *|
    \***********************/
    
    public const int OP_ASSIGN = 0;
    
    public const int OP_ADD = 1;
    
    public const int OP_SUB = 2;
    
    public const int OP_MUL = 3;
    
    public const int OP_DIV = 4;
    
    public const int OP_MOD = 5;
    
    public const int OP_POW = 6;
    
    /******************\
    |* CORE VARIABLES *|
    \******************/
    
    private int $engine = self::ENGINE_NONE;
    
    private GmpValue|null $gmp_value = null;
    
    private BcValue|null $bc_value = null;
    
    /*******************\
    |* MAGIC FUNCTIONS *|
    \*******************/
    
    public function __construct(int|string|Integer|null $value = null)
    {
        // Step 1 - Check Math Extensions Availability
        
        if (class_exists(GmpValue::class))
        {
            $this->engine = self::ENGINE_GMP;
        }
        else if (class_exists(BcValue::class))
        {
            $this->engine = self::ENGINE_BCMATH;
        }
        
        // Step 2 - Set Value If Passed
        
        if ($value !== null)
        {
            $this->evaluate(self::OP_ASSIGN, $value);
        }
    }
    
    public function __toString()
    {
    
        return $this->stringify();
    }
    
    /***************\
    |* GET METHODS *|
    \***************/
    
    public function getEngine() : int
    {
        return $this->engine;
    }
    
    /***************\
    |* SET METHODS *|
    \***************/
    
    public function setEngine(int $engine) : self
    {
        if ($engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                $this->engine = self::ENGINE_GMP;
            }
            else
            {
                throw new \InvalidArgumentException("GMP missing");
            }
        }
        else if ($engine == self::ENGINE_BCMATH)
        {
            if (class_exists(BcValue::class))
            {
                $this->engine = self::ENGINE_BCMATH;
            }
            else
            {
                throw new \InvalidArgumentException("BCMath missing");
            }
        }
        else
        {
            throw new \RuntimeException("Unsupported engine");
        }
        
        return $this->reset();
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    public function stringify() : string
    {
        switch ($this->engine)
        {
            case self::ENGINE_GMP:
                return gmp_strval($this->gmp_value, 10);
            case self::ENGINE_BCMATH:
                return (string)$this->bc_value;
            case self::ENGINE_NONE:
                throw new \RuntimeException("Not implemented");
        }
        
        throw new \LogicException("Unsupported engine");
    }
    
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
    
    private function __evaluate_GMP(int $op, int|string|Integer $value) : self
    {
        if ($value instanceof Integer)
        {
            $value = $value->gmp_value;
        }
        
        switch ($op)
        {
            case self::OP_ASSIGN:
                $this->gmp_value = new GmpValue($value);
                break;
            case self::OP_ADD:
                $this->gmp_value = gmp_add($this->gmp_value, $value);
                break;
            case self::OP_SUB:
                $this->gmp_value = gmp_sub($this->gmp_value, $value);
                break;
            case self::OP_MUL:
                $this->gmp_value = gmp_mul($this->gmp_value, $value);
                break;
            case self::OP_DIV:
                $this->gmp_value = gmp_div($this->gmp_value, $value);
                break;
            case self::OP_MOD:
                $this->gmp_value = gmp_mod($this->gmp_value, $value);
                break;
            case self::OP_POW:
                $this->gmp_value = gmp_pow($this->gmp_value, $value);
                break;
            default:
                throw new \LogicException("Unsupported operation");
        }
        
        return $this;
    }
    
    private function __evaluate_BCMATH(int $op, int|string|Integer $value) : self
    {
        if ($value instanceof Integer)
        {
            $value = $value->bc_value;
        }
        
        switch ($op)
        {
            case self::OP_ASSIGN:
                $this->bc_value = new BcValue($value);
                break;
            case self::OP_ADD:
                $this->bc_value = $this->bc_value->add($value);
                break;
            case self::OP_SUB:
                $this->bc_value = $this->bc_value->sub($value);
                break;
            case self::OP_MUL:
                $this->bc_value = $this->bc_value->mul($value);
                break;
            case self::OP_DIV:
                $this->bc_value = $this->bc_value->div($value);
                break;
            case self::OP_MOD:
                $this->bc_value = $this->bc_value->mod($value);
                break;
            case self::OP_POW:
                $this->bc_value = $this->bc_value->pow($value);
                break;
            default:
                throw new \LogicException("Unsupported operation");
        }
        
        return $this;
    }
    
    private function __evaluate(int $op, int|string|Integer $value) : self
    {
        throw new \RuntimeException("Not implemented");
        
        return $this;
    }
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    public function isZero() : bool
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                return gmp_cmp($this->gmp_value, 0) === 0;
            }
            else
            {
                throw new \InvalidArgumentException("GMP missing");
            }
        }
        else if ($value->engine == self::ENGINE_BCMATH)
        {
            if (class_exists(BcValue::class))
            {
                return $this->bc_value->compare(0) == 0;
            }
            else
            {
                throw new \InvalidArgumentException("BCMath missing");
            }
        }
        
        throw new \RuntimeException("Unsupported engine");
        
        return false;
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    public function assign(string $value) : self
    {
        return $this->evaluate(self::OP_ASSIGN, $value);
    }
    
    public function add(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_ADD, $value);
    }
    
    public function subtract(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_SUB, $value);
    }
    
    public function multiply(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_MUL, $value);
    }
    
    public function divide(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_DIV, $value);
    }
    
    public function modulo(int|string|Integer $value) : self
    {
        return $this->evaluate(self::OP_MOD, $value);
    }
    
    public function power(string $value) : self
    {
        return $this->evaluate(self::OP_POW, $value);
    }
    
    public function reset() : self
    {
        return $this->evaluate(self::OP_ASSIGN, 0);
    }
}
