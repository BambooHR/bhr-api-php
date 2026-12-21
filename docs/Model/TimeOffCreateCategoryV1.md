# # TimeOffCreateCategoryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The name of the time off category. Must be unique among the company&#39;s active categories. |
**unit** | **string** | The unit of measurement for the time off category. |
**color** | **string** | The color for the category, as a six character hex code without a leading \&quot;#\&quot;. Must be one of the supported category colors. Omit or send null to use the company color. | [optional]
**icon** | **string** | The icon for the category. Omit to use the default icon. | [optional]
**paid** | **bool** | Whether time off in this category is paid. | [optional] [default to true]
**include_in_payroll** | **bool** | Whether this category should be included in payroll. Only takes effect when the company has payroll with timecard auto sync enabled; otherwise the created category is not included in payroll. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
