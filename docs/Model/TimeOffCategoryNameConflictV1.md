# # TimeOffCategoryNameConflictV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | Problem type URI identifying the error category | [optional]
**title** | **string** | Short, human-readable summary of the problem type | [optional]
**status** | **int** | HTTP status code for the error | [optional]
**detail** | **string** | Detailed, human-readable explanation specific to this occurrence of the problem | [optional]
**instance** | **string** | URI reference that identifies the specific occurrence of the problem | [optional]
**code** | **string** | Application-specific error code | [optional]
**fields** | **array<string,string>** |  | [optional]
**conflicting_category** | [**\BhrSdk\Model\TimeOffConflictingCategoryV1**](TimeOffConflictingCategoryV1.md) | The category already using the requested name, or null when the conflicting record could not be identified. Always present. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
