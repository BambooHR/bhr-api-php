# # WorksheetEmployeeDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**employee_id** | **string** | Employee ID | [optional]
**employee_name** | **string** | Employee full name | [optional]
**image** | **string** | Employee photo URL | [optional]
**job_title** | **string** | Employee job title | [optional]
**level_and_band** | [**\BhrSdk\Model\LevelAndBandData**](LevelAndBandData.md) | Employee level and band information | [optional]
**hire_date** | **string** | Employee hire date | [optional]
**performance_scores** | [**\BhrSdk\Model\PerformanceScoresData**](PerformanceScoresData.md) | Employee performance scores | [optional]
**last_pay_change** | **string** | Date of last pay change | [optional]
**current_pay** | [**\BhrSdk\Model\MoneyData**](MoneyData.md) | Current pay information | [optional]
**paid_per** | **string** | Paid per value | [optional]
**pay_schedule** | **string** | Pay schedule frequency for PayPeriod employees (e.g., Weekly, Biweekly) | [optional]
**converted_pay** | [**\BhrSdk\Model\MoneyData**](MoneyData.md) | Converted pay information in the cycle currency | [optional]
**compa_ratio** | **float** | Compa-ratio value | [optional]
**range_penetration** | **float** | Range penetration value | [optional]
**pay_serialized_as_unavailable** | **bool** | When true, currentPay and convertedPay serialize as __UNAVAILABLE__ for worksheet API consumers | [optional]
**recommendations** | [**\BhrSdk\Model\EmployeeRecommendationDataObject[]**](EmployeeRecommendationDataObject.md) | List of compensation recommendations | [optional]
**job_title_id** | **string** | Job title ID | [optional]
**job_location** | **string** | Job location name | [optional]
**job_location_id** | **string** | Job location ID | [optional]
**job_division** | **string** | Job division name | [optional]
**job_division_id** | **string** | Job division ID | [optional]
**job_department** | **string** | Job department name | [optional]
**job_department_id** | **string** | Job department ID | [optional]
**is_deleted** | **bool** | True when the employee has no live HRIS row; omit profile links and hovercards | [optional]
**custom_column_values** | **array<string,string>** | Per-employee values for custom worksheet columns, keyed by column_key. Present only when compensation planning V2 is enabled — pre-V2 responses omit this field entirely so existing clients see no wire change. | [optional]
**is_terminated** | **bool** | True when the employee&#39;s recommendations are read-only and not applied. On an open cycle this is the employee&#39;s current status; on a completed cycle it is true only when completion skipped the employee because they were terminated (see terminatedEmployeeSkippedAt), regardless of a later termination or rehire | [optional]
**terminated_employee_skipped_at** | **\DateTime** | When cycle completion left out the employee&#39;s compensation changes because they were terminated (ISO 8601, UTC), for the audit log. This is not the termination date. Set only on a completed cycle; otherwise null. Those employees also report isTerminated as true. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
