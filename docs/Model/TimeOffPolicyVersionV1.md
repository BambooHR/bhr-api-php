# # TimeOffPolicyVersionV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier for the policy version. | [optional] [readonly]
**policy_id** | **int** | The id of the time off policy this version belongs to. | [optional] [readonly]
**effective_date** | **\DateTime** | The date this version becomes effective, in ISO 8601 format (YYYY-MM-DD). Null when the version applies from the beginning of the policy. | [optional]
**status** | **string** | The status of the policy version. | [optional]
**rate_transitions** | **string** | When a rate change between milestones takes effect. | [optional]
**first_accrual** | **string** | How the first accrual is handled when an employee starts partway through an accrual period. | [optional]
**carry_over_ymd** | **string** | The calendar date each year when unused time carries over, in MM-DD format. Null when the version has no annual carryover date, which also covers the anniversary-based carryover the settings UI can configure but this contract cannot express. | [optional]
**negative_balance_reset_on_carry_over** | **bool** | Whether negative balances are reset to zero at the carryover date. Derived from the milestones: the setting is stored as a zero minimum carryover on every milestone rather than as its own field, so a version with no milestones reports false. | [optional] [readonly]
**milestones** | [**\BhrSdk\Model\TimeOffPolicyMilestoneV1[]**](TimeOffPolicyMilestoneV1.md) | The milestones that make up this policy version, ordered chronologically. | [optional] [readonly]
**created_at** | **\DateTime** | UTC timestamp when the policy version was created. Null for legacy versions migrated from the pre-versioning schema without a usable creation timestamp. | [optional] [readonly]
**updated_at** | **\DateTime** | UTC timestamp when the policy version was last updated. Null when the version has never been updated. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
