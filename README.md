# Magento 2 GraphQL Learning Repository

## Overview

This repository contains two Magento 2 GraphQL learning modules built to demonstrate advanced GraphQL extension patterns, custom resolvers, database-backed API operations, and EAV attribute integration.

- `LearningGraphql_FaqGraphQl` implements a full FAQ GraphQL API with CRUD support and DB persistence.
- `LearningGraphql_ProductGraphQl` extends Magento's product GraphQL output with custom product attributes.

## Features

### Module 1: LearningGraphql_FaqGraphQl

- Custom GraphQL query: `faqList`
- Supports filtering by `id` and `category`
- Full CRUD mutations: `createFaq`, `updateFaq`, `deleteFaq`
- Real database connectivity using Magento ResourceModel and Collection
- Declarative schema table creation with `db_schema.xml`

### Module 2: LearningGraphql_ProductGraphQl

- Extends Magento core `ProductInterface`
- Adds custom GraphQL fields: `warranty_info` and `supplier_name`
- Custom field resolvers in `ProductWarranty.php` and `ProductSupplier.php`
- Includes a data patch to create EAV product attributes

## Folder Structure

```
LearningGraphql/
├── FaqGraphQl/
│   ├── registration.php
│   ├── etc/
│   │   ├── module.xml
│   │   ├── schema.graphqls
│   │   ├── db_schema.xml
│   │   └── di.xml
│   └── Model/
│       ├── Faq.php
│       ├── ResourceModel/
│       │   ├── Faq.php
│       │   └── Faq/
│       │       └── Collection.php
│       └── Resolver/
│           ├── FaqList.php
│           ├── CreateFaq.php
│           ├── UpdateFaq.php
│           └── DeleteFaq.php
└── ProductGraphQl/
    ├── registration.php
    ├── etc/
    │   ├── module.xml
    │   ├── schema.graphqls
    │   └── db_schema.xml
    └── Model/
        └── Resolver/
            ├── ProductWarranty.php
            └── ProductSupplier.php
```

## Installation

1. Copy both modules to `app/code/LearningGraphql/`
2. Enable the modules:

```bash
bin/magento module:enable LearningGraphql_FaqGraphQl LearningGraphql_ProductGraphQl
```

3. Apply setup and patch data:

```bash
bin/magento setup:upgrade
```

4. Flush caches:

```bash
bin/magento cache:flush
```

## GraphQL Usage

### FAQ: Fetch all FAQs

```graphql
{
  faqList {
    total_count
    items {
      id
      question
      answer
      category
    }
  }
}
```

### FAQ: Filter by category

```graphql
{
  faqList(category: "Shipping") {
    total_count
    items {
      id
      question
      answer
      category
    }
  }
}
```

### FAQ: Filter by ID

```graphql
{
  faqList(id: 1) {
    total_count
    items {
      id
      question
      answer
      category
    }
  }
}
```

### FAQ: Create a new FAQ

```graphql
mutation {
  createFaq(input: {
    question: "Do you offer gift wrapping?"
    answer: "Yes, available at checkout."
    category: "General"
    is_active: 1
  }) {
    id
    question
    answer
    category
  }
}
```

### FAQ: Update an FAQ

```graphql
mutation {
  updateFaq(id: 1, input: {
    answer: "Updated answer here"
    is_active: 1
  }) {
    id
    question
    answer
    category
  }
}
```

### FAQ: Delete an FAQ

```graphql
mutation {
  deleteFaq(id: 1) {
    success
    message
  }
}
```

### Product query with custom fields

```graphql
{
  products(filter: { sku: { eq: "example-sku" } }) {
    items {
      id
      sku
      name
      warranty_info
      supplier_name
    }
  }
}
```

## Compatibility

- Magento 2.4.x
- PHP 8.1+

## Author
Your Name — [Wakar Ahamad](https://www.linkedin.com/in/wakar-ahamad/)

