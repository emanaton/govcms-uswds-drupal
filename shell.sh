# First, rename directories (from deepest to shallowest to avoid path conflicts)
find . -depth -type d -name "uswds_hrsa_module*" | while read dir; do
    newdir=$(echo "$dir" | sed 's/uswds_hrsa_module/uswds_custom/')
    mv "$dir" "$newdir"
done

# Then, rename files
find . -type f -name "uswds_hrsa_module*" | while read file; do
    newfile=$(echo "$file" | sed 's/uswds_hrsa_module/uswds_custom/')
    mv "$file" "$newfile"
done
