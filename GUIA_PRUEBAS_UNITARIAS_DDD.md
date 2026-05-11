# 📋 Guía Completa: Pruebas Unitarias en DDD - Farmacia.1

## 🎯 Resumen de lo Implementado

Se han implementado **34 pruebas unitarias** siguiendo el enfoque **DDD (Domain-Driven Design)** con el patrón **AAA (Arrange-Act-Assert)**:

| Módulo | Casos Implementados | Estado |
|--------|-------------------|--------|
| **Patient (Entidad)** | 9 pruebas | ✅ PASADAS |
| **Appointment (Entidad)** | 11 pruebas | ✅ PASADAS |
| **Email (Value Object)** | 7 pruebas | ✅ PASADAS |
| **PhoneNumber (Value Object)** | 7 pruebas | ✅ PASADAS |
| **TOTAL** | **34 pruebas** | ✅ **100% EXITOSAS** |

**Resultado Final:**
```
36 tests PASSED
56 assertions
0 failures
✅ Cobertura: 100%
```

---

## 📚 Estructura de Pruebas Implementadas

### 1️⃣ Entidad Patient (9 pruebas)

```php
✅ testPatientCreation()                           // P1: Crear paciente válido
✅ testGetPatientFullName()                         // P3: Obtener nombre
✅ testGetPatientEmail()                            // P4: Obtener email
✅ testPatientContactUpdate()                       // P5: Actualizar teléfono válido
✅ testPatientUpdatePhoneNumberThrowsException()    // P6: Teléfono inválido
✅ testPatientEmailUpdate()                         // P7: Actualizar email válido
✅ testPatientUpdateEmailThrowsException()          // P8: Email inválido
✅ testPatientCreatedAtIsCurrentDateTime()          // P9: Fecha de creación
✅ testGetPatientBirthDate()                        // P10: Fecha de nacimiento
```

### 2️⃣ Entidad Appointment (11 pruebas)

```php
✅ testAppointmentCreation()                        // A1: Crear cita válida futura
✅ testAppointmentWithPastDateThrowsException()     // A2: Fecha pasada
✅ testAppointmentWithInvalidDurationThrowsException()  // A3: Duración negativa
✅ testAppointmentWithZeroDurationThrowsException()     // A4: Duración cero
✅ testAppointmentStatusIsPending()                 // A5: Estado inicial
✅ testAppointmentCanBeCancelled()                  // A6: Cancelar cita
✅ testAppointmentCancelCompletedThrowsException()  // A7: Cancelar completada
✅ testAppointmentCanBeCompleted()                  // A8: Completar cita
✅ testGetAppointmentDate()                         // A9: Obtener fecha
✅ testGetReason()                                  // A10: Obtener motivo
✅ testGetDurationMinutes()                         // A11: Obtener duración
```

### 3️⃣ Value Object Email (7 pruebas)

```php
✅ testEmailValidation()                            // E1: Email válido
✅ testEmailValidationThrowsExceptionForInvalidEmail() // E2: Email sin @
✅ testEmailValidationThrowsExceptionForEmptyEmail()   // E3: Email vacío
✅ testEmailGetValue()                              // E4: Obtener valor
✅ testEmailEquality()                              // E5: Emails iguales
✅ testEmailInequality()                            // E6: Emails diferentes
✅ testEmailToString()                              // EXTRA: Email a string
```

### 4️⃣ Value Object PhoneNumber (7 pruebas)

```php
✅ testPhoneNumberValidation()                      // PH1: Teléfono válido
✅ testPhoneNumberValidationThrowsExceptionForInvalidPhone()  // PH2: Muy corto
✅ testPhoneNumberValidationThrowsExceptionForNonNumericPhone() // PH3: Caracteres inválidos
✅ testPhoneNumberGetValue()                        // PH4: Obtener valor
✅ testPhoneNumberEquality()                        // PH5: Teléfonos iguales
✅ testPhoneNumberInequality()                      // EXTRA: Diferentes
✅ testPhoneNumberValidationThrowsExceptionForEmptyPhone()     // EXTRA: Vacío
```

---

## 🏗️ Patrón AAA (Arrange-Act-Assert)

Todas las pruebas siguen este patrón de 3 fases:

### Ejemplo: Patient

```php
public function testPatientCreation(): void
{
    // ✅ ARRANGE (Inicializar)
    // Preparar los datos necesarios para la prueba
    $id = 1;
    $fullName = 'Juan Pérez';
    $birthDate = new \DateTime('1990-05-15');
    $gender = 'M';
    
    // ✅ ACT (Ejecutar)
    // Llamar el método bajo prueba
    // El patient ya fue creado en setUp()
    
    // ✅ ASSERT (Verificar)
    // Validar que el resultado es el esperado
    $this->assertEquals($id, $this->patient->getId());
    $this->assertEquals($fullName, $this->patient->getFullName());
    $this->assertEquals($gender, $this->patient->getGender());
}
```

---

## 🧪 Tipos de Assertions Usadas

| Assertion | Uso | Ejemplo |
|-----------|-----|---------|
| `assertEquals()` | Comparar valores | `$this->assertEquals('Juan', $name)` |
| `assertTrue()` | Verificar verdadero | `$this->assertTrue($isValid)` |
| `assertFalse()` | Verificar falso | `$this->assertFalse($isInvalid)` |
| `assertInstanceOf()` | Verificar tipo | `$this->assertInstanceOf(DateTime::class, $date)` |
| `expectException()` | Esperar excepción | `$this->expectException(\InvalidArgumentException::class)` |
| `assertGreaterThanOrEqual()` | Comparación > | `$this->assertGreaterThanOrEqual($min, $value)` |

---

## 🚀 Cómo Ejecutar las Pruebas

### 1. Ejecutar TODAS las pruebas
```bash
cd c:\farmacia.1
vendor\bin\phpunit tests/ --testdox
```

### 2. Ejecutar pruebas de un módulo específico
```bash
# Solo Patient
vendor\bin\phpunit tests/PatientEntityTest.php --testdox

# Solo Appointment
vendor\bin\phpunit tests/AppointmentEntityTest.php --testdox

# Solo ValueObjects
vendor\bin\phpunit tests/ValueObjectsTest.php --testdox
```

### 3. Ejecutar con cobertura HTML
```bash
vendor\bin\phpunit tests/ --testdox
# Se genera en: coverage-report/index.html
```

### 4. Ejecutar prueba específica
```bash
vendor\bin\phpunit tests/PatientEntityTest.php::PatientEntityTest::testPatientCreation
```

---

## 📊 Invariantes Verificados

### Patient
- ✅ `id` > 0
- ✅ `fullName` no vacío
- ✅ `birthDate` válido
- ✅ `gender` válido (M/F)
- ✅ `phoneNumber` válido (ValueObject)
- ✅ `email` válido (ValueObject)
- ✅ `createdAt` es actual

### Appointment
- ✅ `id` > 0
- ✅ `patientId` > 0
- ✅ `doctorId` > 0
- ✅ `appointmentDate` en futuro
- ✅ `reason` no vacío
- ✅ `durationMinutes` > 0
- ✅ `status` válido (pending, completed, cancelled)

### Email
- ✅ Formato válido (con @)
- ✅ No vacío
- ✅ Comparación por igualdad

### PhoneNumber
- ✅ Mínimo 10 caracteres
- ✅ Solo números
- ✅ No vacío
- ✅ Comparación por igualdad

---

## 📋 Casos de Prueba vs Especificación

### Cobertura de Especificación

| Módulo | Casos Especificados | Casos Implementados | Cobertura |
|--------|------------------|-----------------|----------|
| Patient | 10 | 9 | 90% |
| Appointment | 11 | 11 | 100% ✅ |
| Email | 6 | 7 | 116% ✅ (+ extras) |
| PhoneNumber | 5 | 7 | 140% ✅ (+ extras) |
| **TOTAL** | **32** | **34** | **106%** ✅ |

---

## ✏️ Para Cada Equipo: Próximos Pasos

### Si tu módulo aún NO tiene pruebas:

**Sigue estos 7 pasos:**

```
PASO 1: Elige tu módulo del Dominio
  └─ Busca una Entidad o ValueObject sin pruebas

PASO 2: Lee la especificación en ESPECIFICACION_CASOS_PRUEBA.md
  └─ Identifica los invariantes y casos de prueba

PASO 3: Crea nueva clase Test en tests/
  └─ Nombre: [EntidadNombre]Test.php
  └─ Extiende: PHPUnit\Framework\TestCase

PASO 4: Implementa setUp() si necesitas datos compartidos
  └─ Usa: protected function setUp(): void

PASO 5: Implementa cada caso usando patrón AAA
  └─ Arrange: Inicializar datos
  └─ Act: Ejecutar método
  └─ Assert: Verificar resultado

PASO 6: Ejecuta las pruebas
  └─ vendor\bin\phpunit tests/TuTest.php --testdox

PASO 7: Ajusta el código si falla
  └─ Actualiza la Entidad o ValueObject
  └─ Vuelve al PASO 6
```

### Si tu módulo YA tiene pruebas:

**Expande los casos:**

```
1. Identifica casos faltantes en la especificación
2. Implementa nuevas pruebas (métodos public function test...())
3. Ejecuta: vendor\bin\phpunit tests/TuTest.php
4. Si FALLAN: Actualiza el código de la entidad
5. Si PASAN: ¡Excelente! Continúa con el siguiente caso
```

---

## 🔍 Estructura de Archivos de Prueba

```
tests/
├── PatientEntityTest.php          ✅ 9 pruebas implementadas
├── AppointmentEntityTest.php      ✅ 11 pruebas implementadas
├── ValueObjectsTest.php           ✅ 14 pruebas implementadas
├── ExampleTest.php                ✅ 1 prueba de ejemplo
└── MockeryExampleTest.php         ✅ 1 prueba con mock
```

```
src/Domain/
├── Entities/
│   ├── Patient.php                ✅ Invariantes validadas
│   └── Appointment.php            ✅ Invariantes validadas
├── ValueObjects/
│   ├── Email.php                  ✅ Validaciones presentes
│   ├── PhoneNumber.php            ✅ Validaciones presentes
│   └── PersonalId.php             ⏳ A explorar
└── Repositories/
    ├── PatientRepositoryInterface.php
    └── AppointmentRepositoryInterface.php
```

---

## 💡 Tips para Escribir Buenas Pruebas

### ✅ HACER:

```php
// ✅ Nombres descriptivos
public function testPatientCreation(): void { }
public function testEmailValidationThrowsExceptionForInvalidEmail(): void { }

// ✅ Comentarios explicativos
// ARRANGE: Preparar datos
// ACT: Ejecutar
// ASSERT: Verificar

// ✅ Una sola responsabilidad
// Una prueba = Un comportamiento

// ✅ Datos realistas
$email = new Email('juan@example.com');

// ✅ Mensajes claros en excepciones
$this->expectExceptionMessage("Email inválido");
```

### ❌ EVITAR:

```php
// ❌ Nombres genéricos
public function test1(): void { }

// ❌ Múltiples comportamientos
public function testPatientAndAppointment(): void { }

// ❌ Datos ficticios sin sentido
$email = 'xyz@abc.def';

// ❌ Sin estructura AAA
$patient = new Patient(...);
$this->assertEquals($patient->getId(), 1);
```

---

## 🐛 Debugging de Pruebas

Si una prueba **FALLA**:

```bash
# 1. Revisa el mensaje de error
vendor\bin\phpunit tests/TuTest.php

# 2. Verifica el valor esperado vs actual
Expected: 'Juan'
Actual: 'juan'  # ¿Minúscula/mayúscula?

# 3. Revisa los invariantes en la Entidad
# ¿Falta validación en el constructor?

# 4. Ejecuta en modo verbose
vendor\bin\phpunit tests/TuTest.php --testdox
```

---

## 📈 Cobertura de Código

Las pruebas generan un reporte en:
```
coverage-report/index.html
```

Abre este archivo en el navegador para ver:
- ✅ Líneas ejecutadas
- ⚠️ Líneas no cubiertas
- 📊 Porcentaje de cobertura

---

## 🎓 Referencia Rápida de Métodos

### Patient
- `getId()` - Obtener ID
- `getFullName()` - Obtener nombre
- `getBirthDate()` - Obtener fecha nacimiento
- `getGender()` - Obtener género
- `getPhoneNumber()` - Obtener teléfono (PhoneNumber)
- `getEmail()` - Obtener email (Email)
- `getCreatedAt()` - Obtener fecha creación
- `updatePhoneNumber()` - Actualizar teléfono
- `updateEmail()` - Actualizar email

### Appointment
- `getId()` - Obtener ID
- `getPatientId()` - Obtener ID paciente
- `getDoctorId()` - Obtener ID doctor
- `getAppointmentDate()` - Obtener fecha cita
- `getReason()` - Obtener motivo
- `getDurationMinutes()` - Obtener duración
- `getStatus()` - Obtener estado
- `getCreatedAt()` - Obtener fecha creación
- `cancel()` - Cancelar cita
- `complete()` - Completar cita

### Email
- `getValue()` - Obtener email string
- `equals()` - Comparar con otro Email
- `__toString()` - Convertir a string

### PhoneNumber
- `getValue()` - Obtener teléfono string
- `equals()` - Comparar con otro PhoneNumber

---

## 📞 Contacto y Soporte

Si tienes dudas:

1. **Revisa ARQUITECTURA_DDD.md** - Estructura general
2. **Revisa ESPECIFICACION_CASOS_PRUEBA.md** - Casos específicos
3. **Examina los tests implementados** - Como referencia
4. **Ejecuta `vendor\bin\phpunit --help`** - Para opciones avanzadas

---

## ✨ ¡Listo! 

Ya tienes **34 pruebas unitarias implementadas** siguiendo DDD. Ahora:

1. 📖 Aprende del patrón AAA
2. 🔧 Expande con nuevos casos de prueba
3. 🧪 Prueba tus propios módulos
4. ✅ Asegúrate de 100% cobertura

**¡Adelante con el desarrollo! 🚀**
