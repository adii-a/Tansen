clr;
clear;
numGroups=input('Enter the no. of groups:');
data=[];
groups=[];
for i=1:numGroups
    n=input('Enter no. of values in group%d\n',i);
    fprintf('Enter %d values for group%d\n',n,i);
    grpData=input('');
    data=[data,grpdata];
    group=[group,repmat({sprintf(group%d,i)},1,length(grpdata)];
end
[p,tbl,stats]=anova1(data,group);
fprintf('\nANOVA TABLE\n');
disp(tbl);
fprintf('p-value from ANOVA:%.4f\n',p);
if p<0.5
    fprintf('Significant diff found, performing multiple comparisons\n');
    multcompare(stats);
else
    fprintf('no');
end