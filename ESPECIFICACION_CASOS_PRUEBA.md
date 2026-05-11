# Especificación de Casos de Prueba - DDD

## Módulo 1: Entidad Patient

### Invariantes de la Entidad Patient

| Invariante | Descripción | Validación |
|------------|-------------|-----------|
| `id` | No puede ser nulo o negativo | `id > 0` |
| `fullName` | No puede ser nulo o vacío | `!empty(fullName)` |
| `birthDate` | No puede ser nula o en el futuro | `birthDate < today()` |
| `gender` | Debe ser M o F | `gender in [M, F]` |
| `phoneNumber` | Debe cumplir patrón de teléfono | `Email ValueObject` |
| `email` | Debe ser un email válido | `PhoneNumber ValueObject` |

### Casos de Prueba - Patient

| ID | Clase/Método | Caso de Prueba | Valores de Prueba | Resultado Esperado | Estado |
|----|--------------|----------------|-------------------|-------------------|--------|
| P1 | `Patient::__construct()` | Crear paciente válido | id=1, fullName="Juan Pérez", birthDate="1990-05-15", gender="M", phoneNumber="1234567890", email="juan@example.com" | Patient creado correctamente con todos los atributos | ✅ PASS |
| P2 | `Patient::__construct()` | Crear paciente con fullName vacío | id=1, fullName="", birthDate="1990-05-15", gender="M", ... | Se lanza excepción (no implementado aún) | ⏳ PENDING |
| P3 | `Patient::getFullName()` | Obtener nombre completo | Patient con fullName="Maria García" | Retorna "Maria García" | ✅ PASS |
| P4 | `Patient::getEmail()` | Obtener email | Patient con email="maria@example.com" | Retorna Email ValueObject válido | ✅ PASS |
| P5 | `Patient::updatePhoneNumber()` | Actualizar teléfono válido | newPhone="9876543210" | phoneNumber se actualiza correctamente | ✅ PASS |
| P6 | `Patient::updatePhoneNumber()` | Actualizar teléfono inválido | newPhone="123" | Se lanza InvalidArgumentException | ✅ PASS |
| P7 | `Patient::updateEmail()` | Actualizar email válido | newEmail="newemail@example.com" | email se actualiza correctamente | ✅ PASS |
| P8 | `Patient::updateEmail()` | Actualizar email inválido | newEmail="invalid-email" | Se lanza InvalidArgumentException | ✅ PASS |
| P9 | `Patient::getCreatedAt()` | Obtener fecha de creación | Patient creado | Retorna DateTime con fecha actual | ✅ PASS |
| P10 | `Patient::getBirthDate()` | Obtener fecha de nacimiento | Patient con birthDate="1990-05-15" | Retorna DateTime correcto | ✅ PASS |

---

## Módulo 2: Entidad Appointment

### Invariantes de la Entidad Appointment

| Invariante | Descripción | Validación |
|------------|-------------|-----------|
| `id` | No puede ser nulo o negativo | `id > 0` |
| `patientId` | No puede ser nulo o negativo | `patientId > 0` |
| `doctorId` | No puede ser nulo o negativo | `doctorId > 0` |
| `appointmentDate` | No puede ser en el pasado | `appointmentDate > now()` |
| `reason` | No puede ser nulo o vacío | `!empty(reason)` |
| `durationMinutes` | Debe ser positivo | `durationMinutes > 0` |
| `status` | Debe ser: pending, completed, cancelled | `status in [pending, completed, cancelled]` |

### Casos de Prueba - Appointment

| ID | Clase/Método | Caso de Prueba | Valores de Prueba | Resultado Esperado | Estado |
|----|--------------|----------------|-------------------|-------------------|--------|
| A1 | `Appointment::__construct()` | Crear cita válida futura | id=1, patientId=1, doctorId=1, appointmentDate="2026-05-20 14:30", reason="Chequeo", duration=30 | Appointment creado correctamente | ✅ PASS |
| A2 | `Appointment::__construct()` | Crear cita con fecha pasada | appointmentDate="2020-05-15 14:30" | Se lanza InvalidArgumentException | ✅ PASS |
| A3 | `Appointment::__construct()` | Crear cita con duración negativa | durationMinutes=-30 | Se lanza InvalidArgumentException | ✅ PASS |
| A4 | `Appointment::__construct()` | Crear cita con duración cero | durationMinutes=0 | Se lanza InvalidArgumentException | ✅ PASS |
| A5 | `Appointment::getStatus()` | Estado inicial de cita | Appointment recién creada | Status es "pending" | ✅ PASS |
| A6 | `Appointment::cancel()` | Cancelar cita válida | Appointment con status="pending" | Status cambia a "cancelled" | ✅ PASS |
| A7 | `Appointment::cancel()` | Cancelar cita completada | Appointment con status="completed" | Se lanza InvalidArgumentException | ✅ PASS |
| A8 | `Appointment::complete()` | Completar cita | Appointment con status="pending" | Status cambia a "completed" | ✅ PASS |
| A9 | `Appointment::getAppointmentDate()` | Obtener fecha de cita | Appointment con appointmentDate="2026-05-20 14:30" | Retorna DateTime correcto | ✅ PASS |
| A10 | `Appointment::getReason()` | Obtener motivo de cita | Appointment con reason="Chequeo general" | Retorna "Chequeo general" | ✅ PASS |
| A11 | `Appointment::getDurationMinutes()` | Obtener duración | Appointment con duration=45 | Retorna 45 | ✅ PASS |

---

## Módulo 3: Value Objects

### Value Object - Email

| ID | Clase/Método | Caso de Prueba | Valores de Prueba | Resultado Esperado | Estado |
|----|--------------|----------------|-------------------|-------------------|--------|
| E1 | `Email::__construct()` | Crear email válido | "user@example.com" | Email creado correctamente | ✅ PASS |
| E2 | `Email::__construct()` | Email inválido - sin @ | "userexample.com" | Se lanza InvalidArgumentException | ✅ PASS |
| E3 | `Email::__construct()` | Email vacío | "" | Se lanza InvalidArgumentException | ✅ PASS |
| E4 | `Email::getValue()` | Obtener valor de email | Email("test@example.com") | Retorna "test@example.com" | ✅ PASS |
| E5 | `Email::equals()` | Comparar emails iguales | Email1("test@example.com"), Email2("test@example.com") | Retorna true | ✅ PASS |
| E6 | `Email::equals()` | Comparar emails diferentes | Email1("test1@example.com"), Email2("test2@example.com") | Retorna false | ✅ PASS |

### Value Object - PhoneNumber

| ID | Clase/Método | Caso de Prueba | Valores de Prueba | Resultado Esperado | Estado |
|----|--------------|----------------|-------------------|-------------------|--------|
| PH1 | `PhoneNumber::__construct()` | Crear teléfono válido | "1234567890" | PhoneNumber creado | ✅ PASS |
| PH2 | `PhoneNumber::__construct()` | Teléfono muy corto | "123" | Se lanza InvalidArgumentException | ✅ PASS |
| PH3 | `PhoneNumber::__construct()` | Teléfono con caracteres inválidos | "12345abc90" | Se lanza InvalidArgumentException | ✅ PASS |
| PH4 | `PhoneNumber::getValue()` | Obtener valor | PhoneNumber("9876543210") | Retorna "9876543210" | ✅ PASS |
| PH5 | `PhoneNumber::equals()` | Comparar teléfonos iguales | PH1("1234567890"), PH2("1234567890") | Retorna true | ✅ PASS |

---

## Resumen de Cobertura

- **Entidades**: 20 casos de prueba
- **Value Objects**: 11 casos de prueba
- **Total**: 31 casos de prueba especificados
- **Cobertura**: Invariantes, comportamiento de negocios, validaciones

