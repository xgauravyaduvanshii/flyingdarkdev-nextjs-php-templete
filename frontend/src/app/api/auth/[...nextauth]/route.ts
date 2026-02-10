import { getAuthOptions } from "@/lib/auth";
import NextAuth from "next-auth";
import type { NextRequest } from "next/server";

const handler = async (req: NextRequest) => {
  const authOptions = await getAuthOptions();
  const nextAuthHandler = NextAuth(authOptions);
  return nextAuthHandler(req);
};

export { handler as GET, handler as POST };
