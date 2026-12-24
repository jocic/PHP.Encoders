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
    
    /******************\
    |* CORE VARIABLES *|
    \******************/
    
    private int $engine = self::ENGINE_NONE;
    
    private GmpValue|null $gmp_value = null;
    
    private BcValue|null $bc_value = null;
    
    /*******************\
    |* MAGIC FUNCTIONS *|
    \*******************/
    
    public function __construct(int|string|null $value = null)
    {
        if (class_exists(GmpValue::class))
        {
            $this->engine = self::ENGINE_GMP;
        }
        else if (class_exists(BcValue::class))
        {
            $this->engine = self::ENGINE_BCMATH;
        }
        
        $this->setValue($value);
    }
    
    /***************\
    |* GET METHODS *|
    \***************/
    
    public function getValue() : string
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            return gmp_strval($this->gmp_value, -16);
        }
        
        if ($this->engine == self::ENGINE_BCMATH)
        {
        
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
        if (class_exists(GmpValue::class))
        {
            $this->gmp_value = gmp_init($value);
        }
        else if (class_exists(BcValue::class))
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
    
    public function setEngine(int $engine) : self
    {
        if ($this->engine == self::ENGINE_GMP)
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
        else if ($this->engine == self::ENGINE_BCMATH)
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
            
        }
        
        return $this->resetValue();
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    public function addValue(int|string|Integer $value) : self
    {
        if (class_exists(GmpValue::class))
        {
            if (is_numeric($value))
            {
                $this->gmp_value = gmp_add($this->gmp_value, $value);
            }
            else if ($value->engine == self::ENGINE_GMP)
            {
                $this->gmp_value = gmp_add(
                    $this->gmp_value, $value->gmp_value);
            }
            else if ($value->engine == self::ENGINE_BCEMATH)
            {
                
            }
            else
            {
                
            }
        }
        else if (class_exists(BcValue::class))
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
    
    public function subtractValue(int|string|Integer $value) : self
    {
        if (class_exists(GmpValue::class))
        {
            if (is_numeric($value))
            {
                $this->gmp_value = gmp_sub($this->gmp_value, $value);
            }
            else if ($value->engine == self::ENGINE_GMP)
            {
                $this->gmp_value = gmp_sub(
                    $this->gmp_value, $value->gmp_value);
            }
            else if ($value->engine == self::ENGINE_BCEMATH)
            {
                
            }
            else
            {
                
            }
        }
        else if (class_exists(BcValue::class))
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
    
    public function multiplyValue(int|string|Integer $value) : self
    {
        if (class_exists(GmpValue::class))
        {
            if (is_numeric($value))
            {
                $this->gmp_value = gmp_mul($this->gmp_value, $value);
            }
            else if ($value->engine == self::ENGINE_GMP)
            {
                $this->gmp_value = gmp_mul(
                    $this->gmp_value, $value->gmp_value);
            }
            else if ($value->engine == self::ENGINE_BCEMATH)
            {
                
            }
            else
            {
                
            }
        }
        else if (class_exists(BcValue::class))
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
    
    public function divideValue(int|string|Integer $value) : self
    {
        if (class_exists(GmpValue::class))
        {
            if (is_numeric($value))
            {
                $this->gmp_value = gmp_div($this->gmp_value, $value);
            }
            else if ($value->engine == self::ENGINE_GMP)
            {
                $this->gmp_value = gmp_div(
                    $this->gmp_value, $value->gmp_value);
            }
            else if ($value->engine == self::ENGINE_BCEMATH)
            {
                
            }
            else
            {
                
            }
        }
        else if (class_exists(BcValue::class))
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    public function findRemainder(int|string|Integer $value) : self
    {
        if (class_exists(GmpValue::class))
        {
            if (is_numeric($value))
            {
                $this->gmp_value = gmp_mod($this->gmp_value, $value);
            }
            else if ($value->engine == self::ENGINE_GMP)
            {
                $this->gmp_value = gmp_mod(
                    $this->gmp_value, $value->gmp_value);
            }
            else if ($value->engine == self::ENGINE_BCEMATH)
            {
                
            }
            else
            {
                
            }
        }
        else if (class_exists(BcValue::class))
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
    
    public function resetValue() : self
    {
        if ($this->engine == self::ENGINE_GMP)
        {
            $this->gmp_value = gmp_init(0);
        }
        else if ($this->engine == self::ENGINE_BCMATH)
        {
            
        }
        else
        {
            
        }
        
        return $this;
    }
}
