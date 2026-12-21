# # TimeTrackingTimeTrackingHourEntryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The hour entry ID. | [optional] [readonly]
**employee_id** | **int** | The employee ID. | [optional]
**timesheet_id** | **int** | The parent timesheet ID. | [optional]
**date** | **\DateTime** | The date of the hour entry. | [optional]
**hours** | **float** | Hours worked. | [optional]
**note** | **string** | Optional note. | [optional]
**project_id** | **int** | Associated project ID. | [optional]
**task_id** | **int** | Associated task ID. | [optional]
**created_at** | **\DateTime** | When the hour entry was created. | [optional] [readonly]
**updated_at** | **\DateTime** | When the hour entry was last updated. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
