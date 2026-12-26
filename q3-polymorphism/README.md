
# Q3 - Polymorphism

**Name:** Kate Anane  
**Student ID:** 22489260  
**Question:** Q3 - Polymorphism

## Description

This program demonstrates polymorphism in PHP using an online checkout system.

The checkout system accepts four payment methods:
- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer

## Payment Methods and Fees

| Payment Method | Fee |
|---|---|
| Mobile Money | 1% |
| Card Payment | 2.5% |
| Cash Payment | No fee |
| Bank Transfer | GHS 3.50 |

## How Polymorphism Is Demonstrated

The PaymentMethod interface defines two methods:
- getName()
- getFee()

Each payment class implements this interface and provides its own version of these methods.

The checkout() function accepts a PaymentMethod object. It does not need to check the specific payment type because each object provides its own payment name and fee.

## Test Results

The program tests all four payment methods using a payment amount of GHS 200.

- Mobile Money fee: GHS 2.00
- Card Payment fee: GHS 5.00
- Cash fee: GHS 0.00
- Bank Transfer fee: GHS 3.50
- Total fees collected: GHS 10.50

It also tests an invalid Mobile Money phone number and catches the InvalidArgumentException.

## Adding a Gift Voucher

To add a Gift Voucher payment method, I would create a new class called GiftVoucher that implements the PaymentMethod interface.

The class would provide its own getName() and getFee() methods.

The checkout() function would not need to be changed because it already accepts any object that implements PaymentMethod.

## How to Run

From the main assignment folder, run:

```bash
php q3-polymorphism/index.php
```
