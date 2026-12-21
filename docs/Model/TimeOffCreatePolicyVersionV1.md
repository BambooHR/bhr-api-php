# # TimeOffCreatePolicyVersionV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**effective_date** | **\DateTime** | The date this version becomes effective, in ISO 8601 format (YYYY-MM-DD). |
**rate_transitions** | **string** | When a rate change between milestones takes effect. | [optional] [default to 'IMMEDIATELY']
**first_accrual** | **string** | How the first accrual is handled when an employee starts partway through an accrual period. | [optional] [default to 'PRORATE']
**carry_over_ymd** | **string** | The calendar date each year when unused time carries over, in MM-DD format. Omit to use January 1. | [optional]
**negative_balance_reset_on_carry_over** | **bool** | When true, negative balances are reset to zero at the carryover date. | [optional] [default to false]
**milestones** | [**\BhrSdk\Model\TimeOffCreatePolicyMilestoneV1[]**](TimeOffCreatePolicyMilestoneV1.md) | The milestones that make up this policy version. At least one is required. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
