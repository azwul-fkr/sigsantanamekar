# Coding Standards

Version: 1.0

---

# Purpose

Dokumen ini mendefinisikan standar implementasi kode pada proyek ExploreSantanaMekar.

Seluruh implementasi wajib mengikuti standar ini.

---

# General Principles

- Clean Code
- SOLID
- DRY
- KISS
- Readability
- Maintainability

---

# PHP

Version

PHP 8.3

Standard

PSR-12

Always use

- Type Hint
- Return Type
- Constructor Property Promotion
- Dependency Injection

Avoid

- Global Helper sebagai Business Logic
- Static State
- Duplicated Code

---

# Laravel

Always use

- Form Request
- Policy
- Middleware
- Service Layer
- Route Model Binding
- Eloquent Relationship

Avoid

- Business Logic dalam Controller
- Query Builder di Blade
- Raw SQL tanpa kebutuhan

---

# Folder Structure

Follow official Laravel structure.

Business Logic

app/Services

Validation

app/Http/Requests

Authorization

app/Policies

Models

app/Models

Controllers

app/Http/Controllers

---

# Blade

Use

Blade Components

Blade Layout

Blade Slots

Avoid

Business Logic

Database Query

---

# Tailwind CSS

Use utility classes.

Avoid custom CSS unless necessary.

Reuse existing components.

---

# Database

Primary Key

UUID

Public Identifier

Slug

Relationship

Eloquent Relationship

Delete Strategy

Soft Delete where specified.

---

# Naming Convention

Class

PascalCase

Method

camelCase

Variable

camelCase

Table

snake_case plural

Column

snake_case

Blade

kebab-case

Route

kebab-case

---

# Controller Rules

Controller must

- Validate Request
- Call Service
- Return Response

Controller must not

- Execute Business Logic
- Execute Complex Query
- Handle Transaction

---

# Service Rules

Service contains

Business Logic

Database Transaction

Workflow

Service never returns View.

---

# Model Rules

Model defines

- Fillable
- Cast
- Relationship

Model does not define

Business Logic

---

# Security

Always

Validate Input

Authorize Request

Escape Output

Hash Password

Use CSRF Protection

---

# Performance

Prefer

Pagination

Eager Loading

Cache

Queue

Avoid

N+1 Query

---

# End