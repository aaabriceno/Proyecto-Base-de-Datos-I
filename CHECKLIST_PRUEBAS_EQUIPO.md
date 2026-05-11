# ✅ CHECKLIST: Implementar Pruebas Unitarias para tu Módulo

## 📝 Instrucciones Iniciales

Este documento es tu checklist personal. **Cópialo y adapta según tu módulo**.

```
Nombre del Integrante: _______________________
Módulo Asignado: ____________________________
Fecha de Inicio: _____________________________
Fecha de Finalización: _______________________
```

---

## 🎯 FASE 1: PREPARACIÓN (15 min)

### [ ] 1.1 - Lee la Documentación
- [ ] Lee [ARQUITECTURA_DDD.md](ARQUITECTURA_DDD.md) - Estructura del proyecto
- [ ] Lee [ESPECIFICACION_CASOS_PRUEBA.md](ESPECIFICACION_CASOS_PRUEBA.md) - Tus casos
- [ ] Lee [TUTORIAL_PASO_A_PASO_PRUEBAS.md](TUTORIAL_PASO_A_PASO_PRUEBAS.md) - Cómo hacer

### [ ] 1.2 - Entiende tu Módulo
```bash
# Ver la entidad/value object que vas a probar
cat "src/Domain/[Entities|ValueObjects]/[TuModulo].php"
```

- [ ] Identifiqué todos los métodos públicos
- [ ] Identifiqué los invariantes
- [ ] Identifiqué las excepciones que se lanzan

### [ ] 1.3 - Planifica Casos de Prueba
Crea una tabla en tu archivo local:

| ID | Método | Caso | Valores | Resultado Esperado |
|----|--------|------|---------|-------------------|
| 1  |        |      |         |                   |
| 2  |        |      |         |                   |
| 3  |        |      |         |                   |

---

## 🚀 FASE 2: IMPLEMENTACIÓN (45 min)

### [ ] 2.1 - Crear Archivo de Prueba

```bash
# Navegar al proyecto
cd c:\farmacia.1

# Crear archivo test
# Nombre: tests/[TuModulo]Test.php
# o: tests/[TuModulo]EntityTest.php
# o: tests/[TuModulo]ValueObjectTest.php

# Ejemplo para PersonalId:
# touch tests/PersonalIdValueObjectTest.php
```

- [ ] Archivo creado con nombre correcto
- [ ] Ubicado en: `tests/`
- [ ] Formato de nombre: `[Modulo][Tipo]Test.php`

### [ ] 2.2 - Escribir Estructura Base

```php
<?php

use Farmacia\Domain\[Entities|ValueObjects]\[TuModulo];
use PHPUnit\Framework\TestCase;

class [TuModulo]Test extends TestCase
{
    private [TuModulo] $[objeto];

    protected function setUp(): void
    {
        // Inicializar el objeto bajo prueba
        $this->[objeto] = new [TuModulo](/* parámetros */);
    }

    // Aquí van los tests
}
```

- [ ] Namespace correcto
- [ ] Use statements correctos
- [ ] Clase extiende TestCase
- [ ] setUp() implementado (si necesario)

### [ ] 2.3 - Implementar Primer Test

Para tu PRIMER CASO:

```php
// ===== CASO [ID]: [Descripción] =====
// Especificación: [Tu descripción]
// Valores de Prueba: [Qué usas]
// Resultado Esperado: [Qué esperas]
public function test[NombreDescriptivo](): void
{
    // ARRANGE (Inicializar)
    
    // ACT (Ejecutar)
    
    // ASSERT (Verificar)
}
```

- [ ] Nombre describe claramente qué prueba
- [ ] ARRANGE claramente separado
- [ ] ACT claramente separado
- [ ] ASSERT claramente separado
- [ ] Comentarios explicativos

### [ ] 2.4 - Ejecutar Primera Prueba

```bash
cd c:\farmacia.1

# Solo tu test
vendor\bin\phpunit tests/[TuModulo]Test.php::NombreDeTuClase::testNombreDelTest

# O todo tu archivo
vendor\bin\phpunit tests/[TuModulo]Test.php --testdox
```

Resultado esperado: 
- [ ] ✅ PASÓ (excelente, continúa)
- [ ] ❌ FALLÓ (normal, actualiza el código)

### [ ] 2.5 - Si Falló: Actualizar Código

```bash
# Ver qué métodos faltan
cat src/Domain/[Entities|ValueObjects]/[TuModulo].php

# Editar el archivo y agregar lo faltante
# - Métodos
# - Validaciones
# - Excepciones
```

- [ ] Identifiqué qué causó la falla
- [ ] Actualicé el código necesario
- [ ] Ejecuté nuevamente
- [ ] ✅ Ahora pasa

### [ ] 2.6 - Implementar Todos los Tests

Repite 2.3, 2.4, 2.5 para CADA caso de prueba:

```
Caso 1: [ ] Completado
Caso 2: [ ] Completado
Caso 3: [ ] Completado
Caso 4: [ ] Completado
Caso 5: [ ] Completado
... más casos ...
```

- [ ] Todos los casos implementados
- [ ] Todos los tests pasando (✅)
- [ ] 0 fallos

---

## 🔍 FASE 3: VERIFICACIÓN (20 min)

### [ ] 3.1 - Ejecutar Todos los Tests de tu Módulo

```bash
vendor\bin\phpunit tests/[TuModulo]Test.php --testdox
```

Verificar que ves:
- [ ] Todos los tests aparecen
- [ ] Todos muestran ✔ (checkmark)
- [ ] Línea final: `OK (X tests, Y assertions)`

### [ ] 3.2 - Ejecutar TODOS los Tests del Proyecto

```bash
vendor\bin\phpunit tests/ --testdox
```

Verificar que:
- [ ] No rompiste tests existentes
- [ ] Todos los tests siguen pasando
- [ ] Línea final: `OK (X tests, Y assertions)`

### [ ] 3.3 - Revisar Cobertura

```bash
# Se genera automáticamente en:
# coverage-report/index.html

# Abrirlo en navegador y revisar:
```

- [ ] Mi módulo está en la lista
- [ ] Tiene alta cobertura (idealmente 100%)
- [ ] No hay líneas de código rojo sin cobertura

---

## ✨ FASE 4: REFACTORIZACIÓN (15 min)

### [ ] 4.1 - Revisar Duplicación

Buscar código repetido:

```php
// ❌ Duplicado
public function testCase1(): void {
    $obj = new MyClass('value1', 'value2');
    $this->assertEquals('expected', $obj->method());
}

public function testCase2(): void {
    $obj = new MyClass('value1', 'value2');  // Duplicado
    $this->assertEquals('other', $obj->method2());
}

// ✅ Refactorizado
private function createObject() {
    return new MyClass('value1', 'value2');
}

public function testCase1(): void {
    $obj = $this->createObject();
    $this->assertEquals('expected', $obj->method());
}

public function testCase2(): void {
    $obj = $this->createObject();
    $this->assertEquals('other', $obj->method2());
}
```

- [ ] Identifiqué duplicación (si existe)
- [ ] Extraje métodos helper
- [ ] Tests siguen funcionando igual

### [ ] 4.2 - Mejorar Legibilidad

- [ ] Nombres de variables son claros
- [ ] Comentarios explican por qué, no qué
- [ ] Orden lógico: ARRANGE, ACT, ASSERT
- [ ] Longitud de métodos < 20 líneas

### [ ] 4.3 - Ejecutar Nuevamente

```bash
vendor\bin\phpunit tests/[TuModulo]Test.php --testdox
```

- [ ] Todos siguen pasando ✅
- [ ] Refactorización exitosa

---

## 📊 FASE 5: DOCUMENTACIÓN (10 min)

### [ ] 5.1 - Comentarios en Pruebas

Cada test debe tener:

```php
// ===== CASO [ID]: [Descripción clara] =====
// Especificación: [Qué debería pasar]
// Valores de Prueba: [Qué datos usas]
// Resultado Esperado: [Qué debería suceder]
public function testNombreDescriptivo(): void
{
    // ...
}
```

- [ ] Cada test tiene estos 4 comentarios
- [ ] ID coincide con especificación
- [ ] Descripción es clara

### [ ] 5.2 - Tabla de Caso vs Prueba

Crea esta tabla en un documento local:

| Caso | Prueba | Estado |
|------|--------|--------|
| P1   | testCase1 | ✅ |
| P2   | testCase2 | ✅ |
| ... | ... | ... |

- [ ] Tabla creada
- [ ] Todos los casos mapeados
- [ ] Todos con estado ✅

---

## 🎯 FASE 6: FINALIZACIÓN (5 min)

### [ ] 6.1 - Resumen Personal

Completa esto:

```
MÓDULO: ______________________________
INTEGRANTE: __________________________

CASOS IMPLEMENTADOS: ___ / ___ (___%)
TESTS EXITOSOS: ___ / ___ (___%)
ASSERTIONS TOTALES: ___

INVARIANTES VALIDADOS:
[ ] Invariante 1: _____________________
[ ] Invariante 2: _____________________
[ ] Invariante 3: _____________________
[ ] ... más invariantes
```

- [ ] Todos los campos completados

### [ ] 6.2 - Commit al Git (Opcional)

```bash
git add tests/[TuModulo]Test.php
git commit -m "Tests: Agregar casos de prueba para [TuModulo]"
git push origin [tu-rama]
```

- [ ] Código committeado
- [ ] Push exitoso

### [ ] 6.3 - Notificar al Equipo

- [ ] Compartir link a tus tests
- [ ] Pedir revisión de pares
- [ ] Célébrar que terminaste 🎉

---

## 🚀 LISTA DE VERIFICACIÓN FINAL

- [ ] **PASO 1:** Leí toda la documentación
- [ ] **PASO 2:** Identifiqué mi módulo y sus invariantes
- [ ] **PASO 3:** Planifiqué los casos de prueba
- [ ] **PASO 4:** Creé archivo test correctamente nombrado
- [ ] **PASO 5:** Implementé estructura base (setUp, imports)
- [ ] **PASO 6:** Implementé TODOS los tests
- [ ] **PASO 7:** Todos los tests PASAN ✅
- [ ] **PASO 8:** No rompí tests existentes
- [ ] **PASO 9:** Refactoricé para legibilidad
- [ ] **PASO 10:** Documenté cada test
- [ ] **PASO 11:** Creé tabla caso vs prueba
- [ ] **PASO 12:** Completé resumen personal

---

## 📞 Ayuda / Recursos

### Si tienes dudas:

1. **¿Cómo estructurar una prueba?**
   → Ver: [TUTORIAL_PASO_A_PASO_PRUEBAS.md](TUTORIAL_PASO_A_PASO_PRUEBAS.md)

2. **¿Qué invariantes debo validar?**
   → Ver: [ESPECIFICACION_CASOS_PRUEBA.md](ESPECIFICACION_CASOS_PRUEBA.md)

3. **¿Qué assertions puedo usar?**
   → Ver: [GUIA_PRUEBAS_UNITARIAS_DDD.md](GUIA_PRUEBAS_UNITARIAS_DDD.md#-tipos-de-assertions-usadas)

4. **¿Cómo ejecutar pruebas?**
   → Usar comando: `vendor\bin\phpunit tests/[TuModulo]Test.php --testdox`

5. **Quiero ver un ejemplo completo**
   → Ver: [tests/PatientEntityTest.php](tests/PatientEntityTest.php)

---

## 🎓 Tiempos Estimados

```
Preparación:        15 min
Implementación:     45 min
Verificación:       20 min
Refactorización:    15 min
Documentación:      10 min
─────────────────────────
TOTAL:             ~2 horas

(Varía según complejidad del módulo)
```

---

## 🏆 Criterio de Aceptación

Tu trabajo está **COMPLETADO** cuando:

- [x] ✅ Todos los tests PASAN
- [x] ✅ 0 fallos, 0 errores
- [x] ✅ Cobertura >= 80%
- [x] ✅ Código legible y documentado
- [x] ✅ No rompe tests existentes
- [x] ✅ Tabla caso vs prueba completada
- [x] ✅ Resumen personal llenado

---

## 🎉 ¡ÉXITO!

Cuando termines este checklist, habrás:

✅ Escrito pruebas unitarias completas  
✅ Validado invariantes de dominio  
✅ Aprendido el patrón AAA  
✅ Contribuido al proyecto  
✅ Mejorando calidad de código  

**¡Felicidades! 🚀**

Ahora, pasa al siguiente módulo o ayuda a otros integrantes.

---

**Versión:** 1.0  
**Fecha:** Junio 2026  
**Proyecto:** Farmacia.1 DDD  
**Tecnología:** PHPUnit + Domain-Driven Design
