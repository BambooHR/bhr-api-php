# # WorksheetApprovalFlowDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**template_id** | **int** | The template ID for the approval flow | [optional]
**status** | [**\BhrSdk\Model\ApprovalFlowStatusDataObject**](ApprovalFlowStatusDataObject.md) | The status of the approval flow | [optional]
**recommender** | [**\BhrSdk\Model\ApprovalParticipantDataObject**](ApprovalParticipantDataObject.md) | The recommender for the approval flow | [optional]
**approvers** | [**\BhrSdk\Model\ApprovalParticipantDataObject[]**](ApprovalParticipantDataObject.md) | The list of approvers in the approval flow | [optional]
**final_approver** | [**\BhrSdk\Model\ApprovalParticipantDataObject**](ApprovalParticipantDataObject.md) | The final approver for the approval flow | [optional]
**budget_details** | [**\BhrSdk\Model\BudgetAllocationView**](BudgetAllocationView.md) | Budget details for the approval flow | [optional]
**worksheet_employees** | [**\BhrSdk\Model\WorksheetEmployeeDataObject[]**](WorksheetEmployeeDataObject.md) | List of employees in this approval flow | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
