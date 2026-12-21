# # TimeTrackingExecuteImportUnprocessableResponseV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | Problem type identifying the error category. |
**title** | **string** | Short summary of the problem. |
**status** | **int** | HTTP status code for the error. | [optional]
**detail** | **string** | Explanation specific to this occurrence. | [optional]
**details** | **string** | Explanation specific to this occurrence, on responses that do not carry &#x60;detail&#x60;. | [optional]
**instance** | **string** | URI of the request the problem occurred on. | [optional]
**code** | **string** | Application-specific error code. | [optional]
**error_row_count** | **int** | Number of rows failing validation. | [optional]
**error_row_ids** | **int[]** | IDs of the rows failing validation, ascending. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
