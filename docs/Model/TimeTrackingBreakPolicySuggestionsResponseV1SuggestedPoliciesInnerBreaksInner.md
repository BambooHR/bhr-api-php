# # TimeTrackingBreakPolicySuggestionsResponseV1SuggestedPoliciesInnerBreaksInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. |
**duration** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. |
**paid** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. |
**availability_type** | **string** |  |
**availability_min_hours_worked** | **float** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
