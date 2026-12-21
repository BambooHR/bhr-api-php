# # TimeTrackingBulkUpsertEmployeeTimeTrackingDataRecordV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**employee_id** | **int** | The employee the record applies to. |
**enabled** | **bool** | True to enable time tracking for the employee, false to disable it. Disabling retains the enrollment record for history. | [optional]
**configuration_id** | **int** | The configuration to enroll the employee in. Null falls back to the company&#39;s GLOBAL configuration. Cannot be sent in the same record that sets enabled to false. | [optional]
**enabled_on** | **\DateTime** | Effective date for the enable, in YYYY-MM-DD format. Only honored while enabled is being set to true; defaults to today. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
