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
    /******************\
    |* CORE CONSTANTS *|
    \******************/
    
    public const int ENGINE_NONE = 0;
    
    public const int ENGINE_GMP = 1;
    
    public const int ENGINE_BCMATH = 2;
    
    public const int OP_ADD = 0;
    
    public const int OP_SUB = 1;
    
    public const int OP_MUL = 2;
    
    public const int OP_DIV = 3;
    
    public const int OP_MOD = 4;
    
    public const int OP_POW = 5;
    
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
        if (class_exists(GmpValue::class))
        {
            $this->engine = self::ENGINE_GMP;
        }
        else if (class_exists(BcValue::class))
        {
            $this->engine = self::ENGINE_BCMATH;
        }
        
        if ($value !== null)
        {
            $this->setValue($value);
        }
    }
    
    /***************\
    |* GET METHODS *|
    \***************/
    
    public function getValue() : string
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            return gmp_strval($this->gmp_value, 10);
        }
        else if ($this->engine == self::ENGINE_BCMATH)
        {
            return (string)$this->bc_value;
        }
        
        return "";
    }
    
    public function getLimbs() : array
    {
        if (   $this->engine == self::ENGINE_GMP
            || $this->engine == self::ENGINE_BCMATH)
        {
            throw new \RuntimeException("Unsupported engine");
        }
        
        return $this->limbs;
    }
    
    public function getEngine() : int
    {
        return $this->engine;
    }
    
    /***************\
    |* SET METHODS *|
    \***************/
    
    public function setValue(int|string|Integer $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = new GmpValue($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = new GmpValue($value->gmp_value);
                }
            }
            else
            {
                throw new \InvalidArgumentException("GMP missing");
            }
        }
        else if ($this->engine == self::ENGINE_BCMATH)
        {
            if (class_exists(BcValue::class))
            {
                if (is_numeric($value))
                {
                    $this->bc_value = new BcValue($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = new BcValue($value->bc_value);
                }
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
        
        return $this;
    }
    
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
        
        return $this->resetValue();
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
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
        }
        
        throw new \LogicException("Unsupported operation");
        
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
        }
        
        throw new \LogicException("Unsupported operation");
        
        return $this;
    }
    
    private function __evaluate(int $op, int|string|Integer $value) : self
    {
        throw new \RuntimeException("Not implemented");
        
        return $this;
    }
    
    
    
    public function addValue(int|string|Integer $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = gmp_add($this->gmp_value, $value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = gmp_add(
                        $this->gmp_value, $value->gmp_value);
                }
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
                if (is_numeric($value))
                {
                    $this->bc_value = $this->bc_value->add($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = $this->bc_value->add($value->bc_value);
                }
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
        
        return $this;
    }
    
    public function subtractValue(int|string|Integer $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = gmp_sub($this->gmp_value, $value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = gmp_sub(
                        $this->gmp_value, $value->gmp_value);
                }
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
                if (is_numeric($value))
                {
                    $this->bc_value = $this->bc_value->sub($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = $this->bc_value->sub($value->bc_value);
                }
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
        
        return $this;
    }
    
    public function multiplyValue(int|string|Integer $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = gmp_mul($this->gmp_value, $value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = gmp_mul(
                        $this->gmp_value, $value->gmp_value);
                }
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
                if (is_numeric($value))
                {
                    $this->bc_value = $this->bc_value->mul($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = $this->bc_value->mul($value->bc_value);
                }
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
        
        return $this;
    }
    
    public function divideValue(int|string|Integer $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = gmp_div($this->gmp_value, $value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = gmp_div(
                        $this->gmp_value, $value->gmp_value);
                }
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
                if (is_numeric($value))
                {
                    $this->bc_value = $this->bc_value->div($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = $this->bc_value->div($value->bc_value);
                }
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
        
        return $this;
    }
    
    public function modValue(int|string|Integer $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = gmp_mod($this->gmp_value, $value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = gmp_mod(
                        $this->gmp_value, $value->gmp_value);
                }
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
                if (is_numeric($value))
                {
                    $this->bc_value = $this->bc_value->mod($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = $this->bc_value->mod($value->bc_value);
                }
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
        
        return $this;
    }
    
    public function powValue(string $value) : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            if (class_exists(GmpValue::class))
            {
                if (is_numeric($value))
                {
                    $this->gmp_value = gmp_pow($this->gmp_value, $value);
                }
                else if ($value instanceof Integer)
                {
                    $this->gmp_value = gmp_pow(
                        $this->gmp_value, $value->gmp_value);
                }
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
                if (is_numeric($value))
                {
                    $this->bc_value = $this->bc_value->pow($value);
                }
                else if ($value instanceof Integer)
                {
                    $this->bc_value = $this->bc_value->pow($value->bc_value);
                }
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
    
    public function resetValue() : self
    {
        return $this->setValue(0);
    }
}
