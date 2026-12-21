# # HourEntryPatchHourEntryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**date** | **\DateTime** | Calendar date the hours are attributed to. Must fall inside an existing pay period for the entry&#39;s employee. | [optional]
**hours** | **float** | Hours worked on this date. Must be greater than zero. | [optional]
**note** | **string** | Free-text note describing the work. Pass null to clear. | [optional]
**project_id** | **int** | Project the hours were logged against. Pass null to clear. | [optional]
**task_id** | **int** | Task within the project. Pass null to clear. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
