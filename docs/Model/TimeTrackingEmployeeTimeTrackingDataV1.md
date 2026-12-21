# # TimeTrackingEmployeeTimeTrackingDataV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The ID of the enrollment record. | [optional] [readonly]
**employee_id** | **int** | The ID of the employee. | [optional]
**configuration_id** | **int** | The ID of the time tracking configuration the employee is enrolled in. Null means the employee falls back to the company&#39;s GLOBAL configuration. | [optional]
**enabled** | **bool** | Whether the employee is enrolled in time tracking. | [optional]
**enabled_on** | **\DateTime** | The date time tracking was enabled for the employee, in YYYY-MM-DD format. Null if never enabled. | [optional]
**timezone** | **string** | The IANA timezone used for this employee&#39;s time tracking. Read-only on this API. Null when the employee has no enabled timezone. | [optional] [readonly]
**clock_in_id** | **int** | The kiosk / badge clock-in ID for this employee. Unique per company. Read-only on this API. | [optional] [readonly]
**created_at** | **\DateTime** | ISO 8601 timestamp when the enrollment record was created. | [optional] [readonly]
**updated_at** | **\DateTime** | ISO 8601 timestamp when the enrollment record was last updated. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
