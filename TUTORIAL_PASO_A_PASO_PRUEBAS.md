# 🚀 Tutorial Paso a Paso: Implementar Tus Propias Pruebas Unitarias

## Scenario: Implementar pruebas para `PersonalId` (Value Object)

Este tutorial mostrará cómo implementar un nuevo módulo desde cero, paso a paso.

---

## ✅ PASO 1: Elegir Módulo

**Mi módulo:** `PersonalId` (Value Object)

### Primero, lee el código existente:

```bash
# Ver qué existe actualmente
cat src/Domain/ValueObjects/PersonalId.php
```

---

## ✅ PASO 2: Especificar Casos de Prueba

Crea una tabla basada en los invariantes del `PersonalId`:

| ID | Clase/Método | Caso de Prueba | Valores de Prueba | Resultado Esperado |
|----|--------------|----------------|-------------------|-------------------|
| PI1 | `PersonalId::__construct()` | Crear ID personal válido | "12345678" | PersonalId creado |
| PI2 | `PersonalId::__construct()` | ID personal vacío | "" | InvalidArgumentException |
| PI3 | `PersonalId::getValue()` | Obtener valor | PersonalId("12345678") | Retorna "12345678" |
| PI4 | `PersonalId::equals()` | IDs iguales | ID1("12345678"), ID2("12345678") | true |
| PI5 | `PersonalId::equals()` | IDs diferentes | ID1("12345678"), ID2("87654321") | false |

---

## ✅ PASO 3: Crear Archivo de Prueba

### Crear: `tests/PersonalIdValueObjectTest.php`

```php
<?php

use Farmacia\Domain\ValueObjects\PersonalId;
use PHPUnit\Framework\TestCase;

class PersonalIdValueObjectTest extends TestCase
{
    // Aquí van las pruebas
}
```

---

## ✅ PASO 4: Implementar Primera Prueba (PI1)

### Agregar la primera prueba:

```php
// ===== CASO PI1: Crear ID personal válido =====
// Especificación: Crear PersonalId con número válido
// Valores de Prueba: "12345678"
// Resultado Esperado: PersonalId creado correctamente
public function testPersonalIdCreation(): void
{
    // ARRANGE (Inicializar)
    $personalIdValue = '12345678';
    
    // ACT (Ejecutar)
    $personalId = new PersonalId($personalIdValue);
    
    // ASSERT (Verificar)
    $this->assertEquals($personalIdValue, $personalId->getValue());
}
```

---

## ✅ PASO 5: Ejecutar la Prueba

```bash
cd c:\farmacia.1

# Ejecutar SOLO esta prueba
vendor\bin\phpunit tests/PersonalIdValueObjectTest.php::PersonalIdValueObjectTest::testPersonalIdCreation --testdox
```

### Resultado esperado:

```
FAILED (1 test, 0 assertions)
Fatal error: Uncaught Error: Call to undefined method Farmacia\Domain\ValueObjects\PersonalId::getValue()
```

**¿Por qué falló?** Porque aún no existe el método `getValue()`.

---

## ✅ PASO 6: Actualizar el Código (PersonalId.php)

### Ver estructura actual:

```bash
cat src/Domain/ValueObjects/PersonalId.php
```

### Implementar métodos faltantes:

```php
<?php

namespace Farmacia\Domain\ValueObjects;

class PersonalId
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty($value)) {
            throw new \InvalidArgumentException("ID personal no puede estar vacío");
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(PersonalId $other): bool
    {
        return $this->value === $other->getValue();
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
```

---

## ✅ PASO 7: Ejecutar Nuevamente

```bash
vendor\bin\phpunit tests/PersonalIdValueObjectTest.php::PersonalIdValueObjectTest::testPersonalIdCreation --testdox
```

### Resultado:

```
✅ PASSED (1 test, 2 assertions)
```

**¡Excelente!** ✅

---

## ✅ PASO 8: Implementar Todas las Pruebas

Agregar el resto de casos de prueba:

```php
<?php

use Farmacia\Domain\ValueObjects\PersonalId;
use PHPUnit\Framework\TestCase;

class PersonalIdValueObjectTest extends TestCase
{
    // ===== CASO PI1: Crear ID personal válido =====
    public function testPersonalIdCreation(): void
    {
        // ARRANGE
        $personalIdValue = '12345678';
        
        // ACT
        $personalId = new PersonalId($personalIdValue);
        
        // ASSERT
        $this->assertEquals($personalIdValue, $personalId->getValue());
    }

    // ===== CASO PI2: ID personal vacío =====
    public function testPersonalIdValidationThrowsExceptionForEmpty(): void
    {
        // ARRANGE
        $emptyValue = '';
        
        // ASSERT - Esperamos excepción
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("ID personal no puede estar vacío");
        
        // ACT
        new PersonalId($emptyValue);
    }

    // ===== CASO PI3: Obtener valor =====
    public function testPersonalIdGetValue(): void
    {
        // ARRANGE
        $personalIdValue = '12345678';
        $personalId = new PersonalId($personalIdValue);
        
        // ACT
        $value = $personalId->getValue();
        
        // ASSERT
        $this->assertEquals($personalIdValue, $value);
    }

    // ===== CASO PI4: IDs iguales =====
    public function testPersonalIdEquality(): void
    {
        // ARRANGE
        $personalIdValue = '12345678';
        $personalId1 = new PersonalId($personalIdValue);
        $personalId2 = new PersonalId($personalIdValue);
        
        // ACT
        $isEqual = $personalId1->equals($personalId2);
        
        // ASSERT
        $this->assertTrue($isEqual);
    }

    // ===== CASO PI5: IDs diferentes =====
    public function testPersonalIdInequality(): void
    {
        // ARRANGE
        $personalId1 = new PersonalId('12345678');
        $personalId2 = new PersonalId('87654321');
        
        // ACT
        $isEqual = $personalId1->equals($personalId2);
        
        // ASSERT
        $this->assertFalse($isEqual);
    }
}
```

---

## ✅ PASO 9: Ejecutar Todas las Pruebas del Módulo

```bash
vendor\bin\phpunit tests/PersonalIdValueObjectTest.php --testdox
```

### Resultado esperado:

```
Personal Id Value Object
 ✔ Personal id creation
 ✔ Personal id validation throws exception for empty
 ✔ Personal id get value
 ✔ Personal id equality
 ✔ Personal id inequality

OK (5 tests, 9 assertions)
```

**¡Todas PASARON!** ✅

---

## ✅ PASO 10: Refactorizar (Opcional)

Si ves código duplicado o poco claro, mejóralo:

```php
// ANTES (Con duplicación)
public function testPersonalIdEquality(): void
{
    $personalId1 = new PersonalId('12345678');
    $personalId2 = new PersonalId('12345678');
    $this->assertTrue($personalId1->equals($personalId2));
}

public function testPersonalIdInequality(): void
{
    $personalId1 = new PersonalId('12345678');
    $personalId2 = new PersonalId('87654321');
    $this->assertFalse($personalId1->equals($personalId2));
}

// DESPUÉS (Usando método helper)
private function createPersonalId(string $value): PersonalId
{
    return new PersonalId($value);
}

public function testPersonalIdEquality(): void
{
    $personalId1 = $this->createPersonalId('12345678');
    $personalId2 = $this->createPersonalId('12345678');
    $this->assertTrue($personalId1->equals($personalId2));
}

public function testPersonalIdInequality(): void
{
    $personalId1 = $this->createPersonalId('12345678');
    $personalId2 = $this->createPersonalId('87654321');
    $this->assertFalse($personalId1->equals($personalId2));
}
```

---

## ✅ PASO 11: Ejecutar TODAS las Pruebas del Proyecto

```bash
vendor\bin\phpunit tests/ --testdox
```

Verifica que tu nuevo módulo no rompió nada:

```
OK (41 tests, 65 assertions)
```

---

## 🎯 Checklist de Implementación

- [ ] **Paso 1:** Elegí mi módulo
- [ ] **Paso 2:** Especifiqué los casos de prueba
- [ ] **Paso 3:** Creé el archivo `tests/[Modulo]Test.php`
- [ ] **Paso 4:** Implementé la primera prueba
- [ ] **Paso 5:** Ejecuté y vi fallar (ROJO)
- [ ] **Paso 6:** Actualicé el código del dominio
- [ ] **Paso 7:** Ejecuté y vi pasar (VERDE)
- [ ] **Paso 8:** Implementé todas las pruebas
- [ ] **Paso 9:** Ejecuté todas mis pruebas
- [ ] **Paso 10:** Refactoricé para claridad
- [ ] **Paso 11:** Ejecuté TODAS las pruebas del proyecto

---

## 🚦 Ciclo TDD (Test-Driven Development)

Este es el enfoque recomendado:

```
1. RED: Escribe prueba que FALLA
   └─ vendor\bin\phpunit

2. GREEN: Escribe código mínimo para pasar
   └─ Actualiza la Entidad

3. REFACTOR: Mejora el código
   └─ Sin cambiar comportamiento

4. REPEAT: Siguiente caso de prueba
   └─ Vuelve a paso 1
```

**Ejemplo visual:**

```
┌─────────────────────────────┐
│ Escribir Test (FALLA)       │ RED 🔴
├─────────────────────────────┤
│ Implementar Código Mínimo   │ GREEN 🟢
├─────────────────────────────┤
│ Refactorizar & Limpiar      │ REFACTOR ♻️
├─────────────────────────────┤
│ Siguiente Caso              │ REPEAT 🔁
└─────────────────────────────┘
```

---

## 💡 Trucos Útiles

### Ver solo FALLOS
```bash
vendor\bin\phpunit tests/PersonalIdValueObjectTest.php --testdox --fail-on-risky
```

### Ejecutar UNA prueba específica
```bash
vendor\bin\phpunit tests/PersonalIdValueObjectTest.php::PersonalIdValueObjectTest::testPersonalIdCreation
```

### Ver cobertura en terminal
```bash
vendor\bin\phpunit tests/PersonalIdValueObjectTest.php --testdox --no-coverage
```

### Debug con var_dump
```php
public function testPersonalIdCreation(): void
{
    $personalId = new PersonalId('12345678');
    var_dump($personalId->getValue()); // Verlo en salida
    $this->assertEquals('12345678', $personalId->getValue());
}
```

---

## ❌ Errores Comunes

### Error 1: Namespace incorrecto
```php
// ❌ MAL
use PersonalId;

// ✅ BIEN
use Farmacia\Domain\ValueObjects\PersonalId;
```

### Error 2: Método no existe
```
Fatal error: Call to undefined method PersonalId::getValue()
```
**Solución:** Implementa el método en la clase `PersonalId.php`

### Error 3: Tipo de dato incorrecto
```php
// ❌ INCORRECTO
$this->assertEquals(12345678, $personalId->getValue()); // int vs string

// ✅ CORRECTO
$this->assertEquals('12345678', $personalId->getValue()); // string vs string
```

### Error 4: Excepción no esperada
```
Expected exception InvalidArgumentException, but got RuntimeException
```
**Solución:** Usa la excepción correcta en el constructor

---

## 📚 Referencias

### Documentación oficial:
- [PHPUnit Documentation](https://phpunit.de)
- [Domain-Driven Design](https://en.wikipedia.org/wiki/Domain-driven_design)
- [Arrange-Act-Assert Pattern](https://xp123.com/articles/3a-arrange-act-assert/)

### En el proyecto:
- [Arquitectura DDD](ARQUITECTURA_DDD.md)
- [Especificación de Casos](ESPECIFICACION_CASOS_PRUEBA.md)
- [Guía Completa](GUIA_PRUEBAS_UNITARIAS_DDD.md)

---

## 🎓 Resumen

**Has aprendido:**

1. ✅ Cómo elegir un módulo para probar
2. ✅ Cómo especificar casos de prueba
3. ✅ Cómo implementar pruebas con patrón AAA
4. ✅ Cómo ejecutar pruebas en terminal
5. ✅ Cómo hacer que falle (RED) y pasar (GREEN)
6. ✅ Cómo refactorizar para mejor código
7. ✅ Cómo usar ciclo TDD

**Ahora estás listo para:**
- 📝 Escribir tus propias pruebas unitarias
- 🧪 Probar la lógica de negocio de tu módulo
- ✅ Asegurar 100% cobertura de código
- 🚀 Contribuir al proyecto farmacia.1

**¡Adelante! 🎉**
