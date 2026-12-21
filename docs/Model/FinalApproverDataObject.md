# # FinalApproverDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**employee_id** | **string** | ID of the approving employee | [optional]
**level** | **int** | Level of the approving employee. jsonSerialize writes the ApprovalStages integer, 999 for the final approver. | [optional]
**is_deleted** | **bool** | Whether the final approver has been deleted from the system | [optional]
**was_skipped** | **bool** | Whether this approval step was skipped (e.g., the final approver was deleted during a Live cycle) | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
