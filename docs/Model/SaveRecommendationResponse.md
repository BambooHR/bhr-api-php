# # SaveRecommendationResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**comp_planning_cycle_id** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**employee_id** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**rec_salary_increase** | **float** |  | [optional]
**rec_salary_increase_type** | **string** |  | [optional]
**rec_bonus_increase** | **float** |  | [optional]
**rec_bonus_increase_type** | **string** |  | [optional]
**rec_equity_increase** | **float** |  | [optional]
**rec_equity_increase_type** | **string** |  | [optional]
**assignee_employee_id** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**approval_stage** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**approval_flow_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**is_current** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**next_approver_employee_id** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
