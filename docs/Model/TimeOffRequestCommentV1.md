# # TimeOffRequestCommentV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier for the comment. | [optional] [readonly]
**employee_id** | **int** | The id of the employee who authored the comment. Null when the author cannot be resolved to an employee, for example a system account. | [optional] [readonly]
**comment** | **string** | The comment text. | [optional]
**created_at** | **\DateTime** | UTC timestamp when the comment was created. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
