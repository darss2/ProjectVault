export const borrowerTypes = {student:'Student', faculty:'Faculty member'};

export function accountLabel(account){
 if(account.role==='admin')return 'Administrator';
 return borrowerTypes[account.borrower_type] || 'Borrower';
}
