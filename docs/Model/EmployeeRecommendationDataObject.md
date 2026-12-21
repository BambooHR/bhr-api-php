# # EmployeeRecommendationDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**is_current** | **bool** | Whether this is the current recommendation | [optional]
**rec_salary_increase** | [**\BhrSdk\Model\RecommendationIncreaseDataObject**](RecommendationIncreaseDataObject.md) | Salary increase recommendation | [optional]
**rec_bonus_increase** | [**\BhrSdk\Model\RecommendationIncreaseDataObject**](RecommendationIncreaseDataObject.md) | Bonus increase recommendation | [optional]
**rec_equity_increase** | [**\BhrSdk\Model\RecommendationIncreaseDataObject**](RecommendationIncreaseDataObject.md) | Equity increase recommendation | [optional]
**approval_flow_template_id** | **string** | ID of the approval flow template | [optional]
**approval_stage** | **int** | Current approval stage | [optional]
**next_approver_employee_id** | **string** | ID of the next approver employee | [optional]
**submitted_date_time** | **\DateTime** | Date and time when the recommendation was submitted | [optional]
**recommending_employee_first_name_last_name** | **string** | Name of the employee who made the recommendation (for Preview As tracking) | [optional]
**recommending_employee_photo_url** | **string** | Photo URL of the employee who made the recommendation (for Preview As tracking) | [optional]
**submitting_employee_first_name_last_name** | **string** | Name of the employee who submitted the recommendation (for Preview As tracking) | [optional]
**submitting_employee_photo_url** | **string** | Photo URL of the employee who submitted the recommendation (for Preview As tracking) | [optional]
**custom_column_values** | **array<string,string>** | Worksheet-sourced custom column values entered at this approval stage, keyed by columnKey | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
