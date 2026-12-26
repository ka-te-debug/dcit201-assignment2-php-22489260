# Question 2: Inheritance – Campus Shop Products

**Name:** Kate Anane  
**Student ID:** 22489260  
**Course:** DCIT 201  
**Question:** Q2 – Inheritance

## 1. Introduction
This project demonstrates inheritance in PHP by developing a campus shop product system. The system manages food items, electronic items and smartphones.

## 2. Classes Created

- **Product:** The parent class containing the product name, price and SKU.
- **FoodItem:** Extends Product and adds an expiry date and an isExpired() method.
- **ElectronicItem:** Extends Product and adds warranty months.
- **SmartPhone:** Extends ElectronicItem and adds storage capacity in GB.

## 3. Inheritance Structure

- FoodItem extends Product.
- ElectronicItem extends Product.
- SmartPhone extends ElectronicItem.
- SmartPhone indirectly inherits from Product.

## 4. Why SmartPhone Can Access $this->name but Not $this->sku

The name property is declared protected in the Product class. Protected properties can be accessed within the class and its subclasses. Therefore, SmartPhone can access $this->name.

The SKU property is declared private. Private properties can only be accessed directly within the class where they are declared. Therefore, SmartPhone cannot directly access $this->sku. It can retrieve the SKU using the public getSku() method inherited from Product.

## 5. Final Method Test

The getSku() method in Product is declared using the final keyword.

When I attempted to override getSku() inside FoodItem, PHP produced the following error:

`Cannot override final method Product::getSku()`

This happens because a final method cannot be overridden by a child class. The temporary method was removed after testing.

## 6. Discount Method

The applyDiscount() method is implemented once in the Product class. FoodItem, ElectronicItem and SmartPhone inherit this method without rewriting it.

The smartphone was tested with a 10% discount, reducing its price from GHS 3,500.00 to GHS 3,150.00.

## 7. Testing

The index.php file tests:

- Creation of two food items.
- Expiry checking for both food items.
- Creation of an electronic item.
- Creation of a smartphone.
- Product summaries.
- Applying a discount to the smartphone.
- The instanceof operator.
- The get_parent_class() function.
- Inheritance between SmartPhone and Product.

## 8. Conclusion

This project demonstrates PHP inheritance, access modifiers, method overriding, final methods, constructors and code reuse. It shows how subclasses can extend the functionality of a parent class.