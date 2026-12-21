# # TimeOffUpdateCategoryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The name of the time off category. Must be unique among all of the company&#39;s categories, including disabled and deleted ones; a collision returns a 409 identifying the category that holds the name. | [optional]
**unit** | **string** | The unit of measurement for the time off category. Changing this converts every existing balance, request, and history amount for the category, and requires &#x60;hoursPerDay&#x60;. | [optional]
**color** | **string** | The color for the category, as a six character hex code without a leading \&quot;#\&quot;. Must be one of the supported category colors. Send null to use the company color. | [optional]
**icon** | **string** | The icon for the category. | [optional]
**paid** | **bool** | Whether time off in this category is paid. | [optional]
**include_in_payroll** | **bool** | Whether this category should be included in payroll. Only takes effect when the company has payroll with timecard auto sync enabled. | [optional]
**enabled** | **bool** | Whether the category is available for new time off requests. Setting this to false disables the category and also removes it from payroll. Disabling an already disabled category is a no-op. | [optional]
**hours_per_day** | **float** | The number of hours in a work day, used to convert existing amounts when &#x60;unit&#x60; changes. Required when &#x60;unit&#x60; differs from the category&#39;s current unit, and ignored otherwise. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
