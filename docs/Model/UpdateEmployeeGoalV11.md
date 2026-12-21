# # UpdateEmployeeGoalV11

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**title** | **string** | Goal title. Empty and whitespace-only titles are rejected. |
**description** | **string** | Goal description. Omit the field to keep the stored description. Null clears it. | [optional]
**due_date** | **\DateTime** | Due date in YYYY-MM-DD format. |
**percent_complete** | **int** | Completion percentage from 0 to 100. Ignored when milestonesEnabled is true, because progress is derived from milestones. When milestonesEnabled is false, defaults to 0 if omitted. When milestonesEnabled is omitted, existing progress is left unchanged unless this value is supplied. | [optional]
**completion_date** | **\DateTime** | The date deductions end for this enrollment (YYYY-MM-DD), or null. | [optional]
**shared_with_employee_ids** | **int[]** | Internal employee IDs the goal is shared with. Must include the goal owner&#39;s internal employee ID and must not be empty. Employee # (&#x60;employeeNumber&#x60;) may target a different employee. |
**aligns_with_option_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**milestones_enabled** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**deleted_milestone_ids** | **int[]** | Milestone ids to delete. Applied only when milestonesEnabled is true. Each id must belong to this goal. | [optional]
**milestones** | [**\BhrSdk\Model\UpdateEmployeeGoalV11MilestonesInner[]**](UpdateEmployeeGoalV11MilestonesInner.md) | Milestones to add or rename. Applied only when milestonesEnabled is true. Include id to rename that milestone. Omit id to add a new milestone. The goal cannot end up with more than 10 milestones. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
