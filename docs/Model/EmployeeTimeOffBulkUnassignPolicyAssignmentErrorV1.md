# # EmployeeTimeOffBulkUnassignPolicyAssignmentErrorV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**record_index** | **int** | Zero-based index of the failed record in the request body. |
**type** | **string** | Problem type URI. |
**title** | **string** | Short summary of the problem. |
**status** | **int** | The HTTP status the single unassign returns for the same record. |
**detail** | **string** | Explanation of the failure. |
**code** | **string** | Error code. &#x60;NOT_FOUND&#x60;, &#x60;FORBIDDEN&#x60; or &#x60;notice_policy&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
