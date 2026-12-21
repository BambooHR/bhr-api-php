# # TimeOffCategoryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier for the time off category. | [optional] [readonly]
**name** | **string** | The name of the time off category. | [optional]
**unit** | **string** | The unit of measurement for the time off category, in either days or hours. | [optional]
**color** | **string** | The color associated with the time off category. | [optional]
**icon** | **string** | The icon representing the time off category. | [optional]
**paid** | **bool** | Indicates if the time off category is paid. | [optional]
**include_in_payroll** | **bool** | Indicates if the time off category should be included in payroll. | [optional]
**enabled** | **bool** | Indicates if the time off category is currently in use. A disabled category is retained for historical records but cannot be selected on new time off requests. | [optional]
**created_at** | **\DateTime** | UTC timestamp when the time off category was created. | [optional] [readonly]
**updated_at** | **\DateTime** | UTC timestamp when the time off category was last updated. | [optional] [readonly]
**deleted_at** | **\DateTime** | UTC timestamp when the time off category was deleted. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
