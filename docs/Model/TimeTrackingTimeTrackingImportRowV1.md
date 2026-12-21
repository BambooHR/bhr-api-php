# # TimeTrackingTimeTrackingImportRowV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Identifier for the row. | [optional]
**import_id** | **int** | Identifier of the import the row belongs to. | [optional]
**row_number** | **int** | Position of the row in the uploaded file, counting the data rows from 1. | [optional]
**employee_number** | **string** | Employee number the hours belong to. | [optional]
**date_worked** | **string** | Date the hours were worked, as &#x60;YYYY-MM-DD&#x60;. A row failing date validation keeps the value the file supplied. | [optional]
**hours_worked** | **string** | Hours worked, to at most four decimal places. | [optional]
**rate_type** | **string** | How the hours are paid. Null when the file supplied a value that is not a recognized rate type. | [optional]
**pay_rate** | **string** | Hourly rate the hours are paid at. | [optional]
**pay_code** | **string** | Pay code applied to the hours. | [optional]
**project_name** | **string** | Project the hours are tracked against. | [optional]
**task_name** | **string** | Task the hours are tracked against. | [optional]
**shift_differential_name** | **string** | Shift differential applied to the hours. | [optional]
**holiday_name** | **string** | Company holiday the hours are attributed to. | [optional]
**qualified_overtime_hours** | **string** | Hours that qualify for overtime, to at most four decimal places. | [optional]
**errors** | **array<string,string>** | Validation failures keyed by the field that failed, or null when the row is valid. | [optional]
**corrections** | [**array<string,\BhrSdk\Model\TimeTrackingTimeTrackingImportRowV1CorrectionsValue>**](TimeTrackingTimeTrackingImportRowV1CorrectionsValue.md) | Values the import corrected on the caller&#39;s behalf, keyed by field, or null when nothing was corrected. Each entry carries the value the file supplied and the corrections applied to it. | [optional]
**time_tracking_id** | **string** | Identifier of the time tracking record the row created. Null until the import is executed. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
