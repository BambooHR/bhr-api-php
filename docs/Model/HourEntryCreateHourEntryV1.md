# # HourEntryCreateHourEntryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**employee_id** | **int** | The employee who owns the entry. |
**date** | **\DateTime** | Calendar date the hours are attributed to. |
**hours** | **float** | Hours worked on this date. Must be greater than zero. |
**note** | **string** | Free-text note describing the work. | [optional]
**project_id** | **int** | Project the hours were logged against. | [optional]
**task_id** | **int** | Task within the project. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
