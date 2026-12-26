# Q4 - Abstraction

**Name:** Kate Anane  
**Student ID:** 22489260  
**Question:** Q4 - Abstraction

## Description

This program demonstrates abstraction in PHP using a report export system.

It generates reports in two formats:
- CSV format
- Markdown format

## Components Used

### 1. Exportable Interface
Defines the methods that every exporter must implement:
- export()
- getFileExtension()

### 2. Timestampable Trait
Provides a reusable stamp() method that adds the report generation date.

### 3. ReportExporter Abstract Class
Implements the Exportable interface and uses the Timestampable trait.

It contains three abstract formatting methods:
- formatHeader()
- formatRow()
- formatFooter()

The export() method is final so subclasses cannot override the main export process.

### 4. CsvExporter
Extends ReportExporter and generates CSV reports.

File extension: .csv

### 5. MarkdownExporter
Extends ReportExporter and generates Markdown reports.

File extension: .md

### 6. saveReport() Function
Accepts an Exportable object, creates an output folder when necessary, and saves the generated report.

## Test Results

The program tests both exporters using three student records.

It:
- Displays the CSV report.
- Displays the Markdown report.
- Saves both reports in the output folder.
- Tests that the abstract ReportExporter class cannot be instantiated.

## Difference Between Interface, Abstract Class and Trait

- **Interface:** Defines methods that implementing classes must provide.
- **Abstract class:** Provides shared structure and can contain both implemented and abstract methods.
- **Trait:** Allows methods to be reused in different classes without inheritance.

## Difference Between Final and Abstract Methods

The final export() method cannot be overridden by subclasses.

The abstract formatting methods must be implemented by the child classes.

## How to Run

From the main assignment folder, run:

```bash
php q4-abstraction/index.php
```

## Generated Files

The program creates:

- output/student-report.csv
- output/student-report.md
