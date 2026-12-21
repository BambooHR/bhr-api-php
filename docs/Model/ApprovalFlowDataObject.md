# # ApprovalFlowDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**recommender** | [**\BhrSdk\Model\RecommenderDataObject**](RecommenderDataObject.md) | The employee who recommends the compensation changes (employeeId can be null if finalApprover is set) | [optional]
**approvers** | [**array<string,\BhrSdk\Model\ApproverDataObject>**](ApproverDataObject.md) | Collection of approvers in the approval flow | [optional]
**is_default** | **bool** | Whether this is the default approval flow | [optional]
**final_approver** | [**\BhrSdk\Model\FinalApproverDataObject**](FinalApproverDataObject.md) | Optional final approver for the approval flow | [optional]
**is_org_default_flow** | **bool** | Whether this flow is the organization chart default | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
